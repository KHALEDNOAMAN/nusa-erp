<?php

namespace App\Domains\Finance\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Finance\Models\Transaction;
use App\Domains\Finance\Models\Account;
use App\Domains\Finance\Models\TransactionCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class TransactionController extends Controller
{
    /**
     * Tampilkan buku besar & rekening kas keuangan.
     */
    public function index()
    {
        $transactions = Transaction::with(['account', 'category'])
            ->latest()
            ->get();

        $accounts = Account::where('is_active', true)->orderBy('name')->get();
        $categories = TransactionCategory::orderBy('name')->get();

        // Ringkasan statistika
        $totalBalance = $accounts->sum('balance');
        $totalIncome = $transactions->where('type', 'income')->sum('amount');
        $totalExpense = $transactions->where('type', 'expense')->sum('amount');

        return view('finance.transactions.index', compact(
            'transactions', 'accounts', 'categories', 'totalBalance', 'totalIncome', 'totalExpense'
        ));
    }

    /**
     * Catat transaksi keuangan manual (Pemasukan / Pengeluaran).
     */
    public function store(Request $request)
    {
        $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'category_id' => 'nullable|exists:transaction_categories,id',
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'description' => 'required|string|max:255',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $tenantId = app('currentTenantId');

                // Get account
                $account = Account::find($request->account_id);
                if (!$account) {
                    throw new Exception('Rekening kas tidak ditemukan.');
                }

                $amount = (float) $request->amount;

                // Adjust balance
                if ($request->type === 'expense') {
                    if ($account->balance < $amount) {
                        throw new Exception("Saldo di rekening '{$account->name}' tidak mencukupi (Saldo: {$account->balance}).");
                    }
                    $account->balance -= $amount;
                } else {
                    $account->balance += $amount;
                }
                $account->save();

                // Create Transaction
                Transaction::create([
                    'tenant_id' => $tenantId,
                    'account_id' => $request->account_id,
                    'category_id' => $request->category_id,
                    'type' => $request->type,
                    'amount' => $amount,
                    'description' => $request->description,
                    'transaction_date' => $request->transaction_date,
                    'created_by' => Auth::id(),
                ]);
            });

            if ($request->ajax()) {
                // Reload fresh account balances
                $freshAccounts = Account::where('is_active', true)->orderBy('name')->get();
                $freshTrx = Transaction::with(['account', 'category'])->latest()->first();
                return response()->json(['success' => true, 'message' => 'Transaksi berhasil dicatat.', 'transaction' => $freshTrx, 'accounts' => $freshAccounts]);
            }
            return redirect()->back()->with('success', 'Transaksi keuangan berhasil dicatatkan.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->withInput()->with('error', 'Gagal mencatat transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Hapus transaksi manual & kembalikan saldo.
     */
    public function destroy(Request $request, $tenant, Transaction $transaction)
    {
        $tenantId = app('currentTenantId');
        if ($transaction->tenant_id !== $tenantId) {
            abort(403, 'Akses ditolak.');
        }

        try {
            DB::transaction(function () use ($transaction) {
                $account = Account::find($transaction->account_id);
                if ($account) {
                    $amount = (float) $transaction->amount;
                    if ($transaction->type === 'expense') {
                        $account->balance += $amount;
                    } else {
                        if ($account->balance < $amount) {
                            throw new Exception("Tidak dapat menghapus pemasukan karena saldo kas akan bernilai minus.");
                        }
                        $account->balance -= $amount;
                    }
                    $account->save();
                }

                $transaction->delete();
            });

            if ($request->ajax()) {
                $freshAccounts = Account::where('is_active', true)->orderBy('name')->get();
                return response()->json(['success' => true, 'message' => 'Transaksi berhasil dihapus.', 'accounts' => $freshAccounts]);
            }
            return redirect()->back()->with('success', 'Transaksi berhasil dihapus dan saldo rekening disesuaikan.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Simpan rekening kas baru.
     */
    public function storeAccount(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:cash,bank,credit',
            'balance' => 'required|numeric|min:0',
        ]);

        try {
            $tenantId = app('currentTenantId');
            Account::create([
                'tenant_id' => $tenantId,
                'name' => $request->name,
                'type' => $request->type,
                'balance' => $request->balance,
                'is_active' => true,
            ]);

            if ($request->ajax()) {
                $freshAccounts = Account::where('is_active', true)->orderBy('name')->get();
                return response()->json(['success' => true, 'message' => 'Rekening berhasil ditambahkan.', 'accounts' => $freshAccounts]);
            }
            return redirect()->back()->with('success', 'Rekening berhasil ditambahkan.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal menambahkan rekening: ' . $e->getMessage());
        }
    }

    /**
     * Perbarui rekening kas.
     */
    public function updateAccount(Request $request, $tenant, Account $account)
    {
        $tenantId = app('currentTenantId');
        if ($account->tenant_id !== $tenantId) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:cash,bank,credit',
            'balance' => 'required|numeric',
        ]);

        try {
            $account->update([
                'name' => $request->name,
                'type' => $request->type,
                'balance' => $request->balance,
            ]);

            if ($request->ajax()) {
                $freshAccounts = Account::where('is_active', true)->orderBy('name')->get();
                return response()->json(['success' => true, 'message' => 'Rekening berhasil diperbarui.', 'accounts' => $freshAccounts]);
            }
            return redirect()->back()->with('success', 'Rekening berhasil diperbarui.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal memperbarui rekening: ' . $e->getMessage());
        }
    }

    /**
     * Hapus atau nonaktifkan rekening kas.
     */
    public function destroyAccount(Request $request, $tenant, Account $account)
    {
        $tenantId = app('currentTenantId');
        if ($account->tenant_id !== $tenantId) {
            abort(403, 'Akses ditolak.');
        }

        try {
            if ($account->transactions()->exists()) {
                $account->is_active = false;
                $account->save();
                $msg = 'Rekening dinonaktifkan karena memiliki riwayat transaksi.';
            } else {
                $account->delete();
                $msg = 'Rekening berhasil dihapus.';
            }

            if ($request->ajax()) {
                $freshAccounts = Account::where('is_active', true)->orderBy('name')->get();
                return response()->json(['success' => true, 'message' => $msg, 'accounts' => $freshAccounts]);
            }
            return redirect()->back()->with('success', $msg);
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal menghapus rekening: ' . $e->getMessage());
        }
    }

    /**
     * Simpan kategori transaksi baru.
     */
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:income,expense',
            'color' => 'nullable|string|max:7',
        ]);

        try {
            $tenantId = app('currentTenantId');
            TransactionCategory::create([
                'tenant_id' => $tenantId,
                'name' => $request->name,
                'type' => $request->type,
                'color' => $request->color ?? '#3b82f6',
            ]);

            if ($request->ajax()) {
                $freshCategories = TransactionCategory::orderBy('name')->get();
                return response()->json(['success' => true, 'message' => 'Kategori berhasil ditambahkan.', 'categories' => $freshCategories]);
            }
            return redirect()->back()->with('success', 'Kategori berhasil ditambahkan.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal menambahkan kategori: ' . $e->getMessage());
        }
    }

    /**
     * Hapus kategori transaksi.
     */
    public function destroyCategory(Request $request, $tenant, TransactionCategory $category)
    {
        $tenantId = app('currentTenantId');
        if ($category->tenant_id !== $tenantId) {
            abort(403, 'Akses ditolak.');
        }

        try {
            $category->delete();

            if ($request->ajax()) {
                $freshCategories = TransactionCategory::orderBy('name')->get();
                return response()->json(['success' => true, 'message' => 'Kategori berhasil dihapus.', 'categories' => $freshCategories]);
            }
            return redirect()->back()->with('success', 'Kategori berhasil dihapus.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal menghapus kategori: ' . $e->getMessage());
        }
    }
}
