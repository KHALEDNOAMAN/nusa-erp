<?php

namespace App\Domains\Employee\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Employee\Models\Employee;
use App\Domains\Employee\Models\Department;
use App\Domains\Employee\Models\Position;
use Illuminate\Http\Request;
use Exception;

class EmployeeController extends Controller
{
    /**
     * Tampilkan daftar karyawan & statistik SDM.
     */
    public function index()
    {
        $employees = Employee::with(['department', 'position'])
            ->latest()
            ->get();

        $departments = Department::orderBy('name')->get();
        $positions = Position::orderBy('name')->get();

        // Ringkasan statistika
        $totalCount = $employees->count();
        $activeCount = $employees->where('status', 'active')->count();
        $resignedCount = $employees->where('status', 'resigned')->count();

        return view('employee.employees.index', compact(
            'employees', 'departments', 'positions', 'totalCount', 'activeCount', 'resignedCount'
        ));
    }

    /**
     * Daftarkan karyawan baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'employee_id' => 'required|string|max:50|unique:employees,employee_id',
            'nik' => 'required|string|max:30|unique:employees,nik',
            'join_date' => 'required|date',
            'salary' => 'required|numeric|min:0',
            'department_id' => 'nullable|exists:departments,id',
            'position_id' => 'nullable|exists:positions,id',
            'status' => 'required|in:active,inactive,resigned',
        ]);

        try {
            $tenantId = app('currentTenantId');

            $employee = Employee::create([
                'tenant_id' => $tenantId,
                'name' => $request->name,
                'employee_id' => $request->employee_id,
                'nik' => $request->nik,
                'join_date' => $request->join_date,
                'salary' => $request->salary,
                'department_id' => $request->department_id,
                'position_id' => $request->position_id,
                'status' => $request->status,
            ]);

            if ($request->ajax()) {
                $employee->load(['department', 'position']);
                return response()->json(['success' => true, 'message' => 'Karyawan baru berhasil didaftarkan.', 'data' => $employee]);
            }
            return redirect()->back()->with('success', 'Karyawan baru berhasil didaftarkan.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->withInput()->with('error', 'Gagal mendaftarkan karyawan: ' . $e->getMessage());
        }
    }

    /**
     * Hapus data karyawan (Soft Delete).
     */
    public function destroy(Request $request, $tenant, Employee $employee)
    {
        $tenantId = app('currentTenantId');
        if ($employee->tenant_id !== $tenantId) {
            abort(403, 'Akses ditolak.');
        }

        try {
            $employee->delete();
            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Data karyawan berhasil dihapus.']);
            }
            return redirect()->back()->with('success', 'Data karyawan berhasil dihapus.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal menghapus data karyawan: ' . $e->getMessage());
        }
    }
}
