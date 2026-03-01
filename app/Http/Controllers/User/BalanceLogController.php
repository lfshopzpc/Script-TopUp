<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\WalletLog;

class BalanceLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = WalletLog::where('user_id', Auth::id())->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ref_id', 'like', "%$search%")
                  ->orWhere('amount', 'like', "%$search%");
            });
        }
    
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $balanceLogs = $query->paginate(10)->withQueryString();

        return view('pages.user.balance_log.index', compact('balanceLogs'));
    }
}
