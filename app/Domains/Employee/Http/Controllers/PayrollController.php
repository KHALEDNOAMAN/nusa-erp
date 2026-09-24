<?php

namespace App\Domains\Employee\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Employee\Models\PayrollRun;
use App\Domains\Employee\Models\PayrollSlip;
use App\Domains\Employee\Models\PayrollComponent;
use App\Domains\Employee\Models\Employee;
use App\Domains\Finance\Models\Transaction;
use App\Domains\Finance\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class PayrollController extends Controller
{
    public function index()
    {
        $tenantId = app('currentTenantId');

        $runs = PayrollRun::where('tenant_id', $tenantId)
            ->with(['creator', 'slips.employee'])
            ->latest()
            ->get();

        $components = PayrollComponent::where('tenant_id', $tenantId)->where('is_active', true)->get();
        $employees = Employee::where('tenant_id', $tenantId)->where('status', 'active')->get();

        $totalPaid = $runs->where('status', 'paid')->sum('total_net');
        $totalRuns = $runs->count();

        return view('employee.payroll.index', compact('runs', 'components', 'employees', 'totalPaid', 'totalRuns'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'period' => 'required|string|regex:/^\d{4}-\d{2}$/',
            'pay_date' => 'required|date',
            'components' => 'nullable|array',
            'components.*.id' => 'required|exists:payroll_components,id',
            'components.*.amount' => 'required|numeric|min:0',
        ]);

        try {
            $run = DB::transaction(function () use ($request) {
                $tenantId = app('currentTenantId');

                // Check no duplicate period
                $existing = PayrollRun::where('tenant_id', $tenantId)->where('period', $request->period)->first();
                if ($existing) {
                    throw new Exception("Penggajian untuk periode {$request->period} sudah dibuat sebelumnya.");
                }

                $employees = Employee::where('tenant_id', $tenantId)->where('status', 'active')->get();
                if ($employees->isEmpty()) {
                    throw new Exception('Tidak ada karyawan aktif untuk diproses.');
                }

                $totalGross = 0;
                $totalDeductions = 0;
                $slips = [];

                foreach ($employees as $employee) {
                    $baseSalary = (float) $employee->salary;
                    $allowances = 0;
                    $deductions = 0;
                    $details = [];

                    // Apply components
                    foreach ($request->components ?? [] as $comp) {
                        $component = PayrollComponent::find($comp['id']);
                        if (!$component) continue;

                        $amount = $component->is_percentage ? ($baseSalary * (float) $comp['amount'] / 100) : (float) $comp['amount'];

                        $details[] = [
                            'name' => $component->name,
                            'type' => $component->type,
                            'amount' => $amount,
                        ];

                        if ($component->type === 'allowance') {
                            $allowances += $amount;
                        } else {
                            $deductions += $amount;
                        }
                    }

                    $gross = $baseSalary + $allowances;
                    $net = max(0, $gross - $deductions);
                    $totalGross += $gross;
                    $totalDeductions += $deductions;

                    $slips[] = [
                        'employee_id' => $employee->id,
                        'base_salary' => $baseSalary,
                        'total_allowances' => $allowances,
                        'total_deductions' => $deductions,
                        'gross_salary' => $gross,
                        'net_salary' => $net,
                        'working_days' => 26, // default working days
                        'absent_days' => 0,
                        'component_details' => json_encode($details),
                        'status' => 'draft',
                    ];
                }

                $totalNet = $totalGross - $totalDeductions;

                $run = PayrollRun::create([
                    'tenant_id' => $tenantId,
                    'period' => $request->period,
                    'pay_date' => $request->pay_date,
                    'status' => 'processed',
                    'total_gross' => $totalGross,
                    'total_deductions' => $totalDeductions,
                    'total_net' => $totalNet,
                    'created_by' => Auth::id(),
                ]);

                foreach ($slips as $slip) {
                    $slip['payroll_run_id'] = $run->id;
                    PayrollSlip::create($slip);
                }

                return $run;
            });

            if ($request->ajax()) {
                $tenantId = app('currentTenantId');
                $freshRuns = PayrollRun::where('tenant_id', $tenantId)->with(['creator', 'slips.employee'])->latest()->get();
                return response()->json([
                    'success' => true,
                    'message' => "Penggajian periode {$request->period} berhasil diproses.",
                    'runs' => $freshRuns
                ]);
            }

            return redirect()->back()->with('success', 'Penggajian berhasil diproses.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal memproses penggajian: ' . $e->getMessage());
        }
    }

    public function show($tenant, PayrollRun $payroll)
    {
        $tenantId = app('currentTenantId');
        if ($payroll->tenant_id !== $tenantId) abort(403);

        $payroll->load(['slips.employee.department', 'slips.employee.position', 'creator']);

        return view('employee.payroll.show', compact('payroll'));
    }

    public function finalize(Request $request, $tenant, PayrollRun $payroll)
    {
        $tenantId = app('currentTenantId');
        if ($payroll->tenant_id !== $tenantId) abort(403);
        if ($payroll->status === 'paid') {
            return response()->json(['success' => false, 'message' => 'Penggajian sudah dibayarkan.'], 422);
        }

        try {
            DB::transaction(function () use ($payroll, $tenantId) {
                // Mark all slips as paid
                $payroll->slips()->update(['status' => 'paid']);
                $payroll->update(['status' => 'paid']);

                // Record salary expense in finance ledger
                $account = Account::where('tenant_id', $tenantId)->where('is_active', true)->first();
                if ($account) {
                    Transaction::create([
                        'tenant_id' => $tenantId,
                        'account_id' => $account->id,
                        'type' => 'expense',
                        'amount' => $payroll->total_net,
                        'description' => "Pembayaran Gaji Periode {$payroll->period}",
                        'reference_type' => PayrollRun::class,
                        'reference_id' => $payroll->id,
                        'transaction_date' => $payroll->pay_date,
                        'created_by' => Auth::id(),
                    ]);
                    $account->balance -= (float) $payroll->total_net;
                    $account->save();
                }
            });

            return response()->json(['success' => true, 'message' => 'Gaji berhasil dibayarkan. Pengeluaran kas telah dicatat.']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function slip($tenant, PayrollRun $payroll, PayrollSlip $slip)
    {
        $tenantId = app('currentTenantId');
        if ($payroll->tenant_id !== $tenantId) abort(403);

        $slip->load(['employee.department', 'employee.position']);
        $currentTenant = \App\Domains\Tenant\Models\Tenant::find($tenantId);

        return view('employee.payroll.slip', compact('payroll', 'slip', 'currentTenant'));
    }

    public function destroy(Request $request, $tenant, PayrollRun $payroll)
    {
        $tenantId = app('currentTenantId');
        if ($payroll->tenant_id !== $tenantId) abort(403);
        if ($payroll->status === 'paid') {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Penggajian yang sudah dibayar tidak dapat dihapus.'], 422);
            }
            return redirect()->back()->with('error', 'Penggajian yang sudah dibayar tidak dapat dihapus.');
        }

        $payroll->slips()->delete();
        $payroll->delete();

        if ($request->ajax()) {
            $freshRuns = PayrollRun::where('tenant_id', $tenantId)->with(['creator', 'slips.employee'])->latest()->get();
            return response()->json(['success' => true, 'message' => 'Data penggajian dihapus.', 'runs' => $freshRuns]);
        }
        return redirect()->back()->with('success', 'Data penggajian dihapus.');
    }
}
