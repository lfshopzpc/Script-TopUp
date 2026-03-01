<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function index(): View
    {
        $today = now();
        $startOfWeek = now()->startOfWeek();
        $startOfMonth = now()->startOfMonth();
        $startOfLastMonth = now()->subMonth()->startOfMonth();
        $endOfLastMonth = now()->subMonth()->endOfMonth();
        $startOfYear = now()->startOfYear();
        $startOfLastYear = now()->subYear()->startOfYear();
        $endOfLastYear = now()->subYear()->endOfYear();

        // 1. Hari ini
        $todayTotal = Transaction::whereDate('created_at', $today)
            ->where('trx_status', 'Sukses')
            ->sum('total_price');

        // 2. Minggu ini
        $weekTotal = Transaction::where('created_at', '>=', $startOfWeek)
            ->where('trx_status', 'Sukses')
            ->sum('total_price');

        // 3. Bulan ini
        $monthTotal = Transaction::where('created_at', '>=', $startOfMonth)
            ->where('trx_status', 'Sukses')
            ->sum('total_price');

        // 4. Bulan lalu
        $lastMonthTotal = Transaction::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
            ->where('trx_status', 'Sukses')
            ->sum('total_price');

        // 5. Tahun ini
        $yearTotal = Transaction::where('created_at', '>=', $startOfYear)
            ->where('trx_status', 'Sukses')
            ->sum('total_price');

        // 6. Tahun lalu
        $lastYearTotal = Transaction::whereBetween('created_at', [$startOfLastYear, $endOfLastYear])
            ->where('trx_status', 'Sukses')
            ->sum('total_price');

        // 7. Produk paling sering terjual
        $topProducts = Transaction::select('code_product', DB::raw('COUNT(*) as total'))
            ->where('trx_status', 'Sukses')
            ->groupBy('code_product')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // 8. User paling banyak transaksi
        $topUsers = Transaction::select('user_id', DB::raw('COUNT(*) as total'))
            ->where('trx_status', 'Sukses')
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->with('user')
            ->limit(5)
            ->get();

        // 9. Total saldo semua user
        $totalBalance = User::sum('balance');

        return view('pages.admin.analytics', compact(
            'todayTotal',
            'weekTotal',
            'monthTotal',
            'lastMonthTotal',
            'yearTotal',
            'lastYearTotal',
            'topProducts',
            'topUsers',
            'totalBalance'
        ));
    }
}