<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Topup;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TopupController extends Controller
{
    /**
     * Display a listing of topups.
     */
    public function index(Request $request): View
    {
        $query = Topup::with(['user', 'paymentMethod']);
    
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('topup_id', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', fn ($u) =>
                      $u->where('name', 'like', '%' . $request->search . '%')
                  );
            });
        }
    
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
    
        if ($request->filled('provider')) {
            $query->whereHas('paymentMethod', fn ($q) =>
                $q->where('provider', $request->provider)
            );
        }
    
        $topups = $query->latest()->paginate(10)->withQueryString();
    
        return view('pages.admin.topups.index', compact('topups'));
    }

    /**
     * Show the detail of a topup.
     */
    public function show(Topup $topup)
    {
        $topup->load(['user', 'paymentMethod']);
        return view('pages.admin.topups.show', compact('topup'));
    }

    /**
     * Approve a topup (mark as paid & add balance).
     */
    public function approve(Topup $topup)
    {
        if ($topup->status !== 'pending') {
            return back()->with('error', 'Topup sudah diproses.');
        }
    
        DB::transaction(function () use ($topup) {
    
            $topup->update([
                'status'  => 'Paid',
                'paid_at' => now(),
            ]);
    
            $user = $topup->user;
    
            $balanceBefore = $user->balance;
    
            $user->increment('balance', $topup->amount);
    
            $balanceAfter = $balanceBefore + $topup->amount;
    
            $user->walletLogs()->create([
                'type'            => 'credit',
                'source'          => 'admin adjust',
                'amount'          => $topup->amount,
                'balance_before'  => $balanceBefore,
                'balance_after'   => $balanceAfter,
                'description'     => 'Topup via ' . $topup->paymentMethod->name,
                'ref_id'          => $topup->topup_id,
            ]);
        });
    
        return back()->with('success', 'Topup berhasil di-approve & saldo ditambahkan.');
    }

    /**
     * Reject a topup.
     */
    public function reject(Request $request, Topup $topup)
    {
        $request->validate([
            'note' => 'nullable|string|max:255',
        ]);

        if ($topup->status !== 'pending') {
            return back()->with('error', 'Topup sudah diproses.');
        }

        $topup->update([
            'status' => 'Failed',
            'note'   => $request->note,
        ]);

        return back()->with('success', 'Topup berhasil ditolak.');
    }

    /**
     * Delete topup (only if not paid).
     */
    public function destroy(Topup $topup)
    {
        if ($topup->status === 'Paid') {
            return back()->with('error', 'Topup yang sudah dibayar tidak bisa dihapus.');
        }

        $topup->delete();

        return back()->with('success', 'Topup berhasil dihapus.');
    }
}