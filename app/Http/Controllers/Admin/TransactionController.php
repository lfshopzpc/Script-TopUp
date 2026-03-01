<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class TransactionController extends Controller
{

    public function index(Request $request): View
    {
        $query = Transaction::with('user');
    
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('trx_id', 'like', "%$search%")
                  ->orWhere('ref_id', 'like', "%$search%")
                  ->orWhere('code_product', 'like', "%$search%");
            });
        }
    
        if ($request->filled('trx_status')) {
            $query->where('trx_status', $request->trx_status);
        }
    
        if ($request->sort === 'price_asc') {
            $query->orderBy('total_price', 'asc');
        } elseif ($request->sort === 'price_desc') {
            $query->orderBy('total_price', 'desc');
        } else {
            $query->latest();
        }
    
        $transactions = $query->paginate(10)->withQueryString();
    
        return view('pages.admin.transactions.index', compact('transactions'));
    }

    public function edit(Transaction $transaction)
    {
        return view('pages.admin.transactions.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $validated = $request->validate([
            'trx_status' => 'required|in:Sukses,Pending,Gagal',
        ]);
    
        $transaction->update($validated);
    
        return redirect()
            ->route('admin.transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $transaction->delete();

        return redirect()
            ->route('admin.transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}