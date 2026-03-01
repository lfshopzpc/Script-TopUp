<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use App\Models\User;
use App\Models\Product;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        // 1. Statistik User
        $totalUsers = User::count();
        $todayUsers = User::whereDate('created_at', $today)->count();
        $yesterdayUsers = User::whereDate('created_at', $yesterday)->count();
        $userDiff = $todayUsers - $yesterdayUsers;

        // 2. Statistik Transaksi & Finansial
        $totalTransactions = Transaction::count();
        $pendingTransactions = Transaction::where('trx_status', 'Pending')->count();
        
        // Omzet & Profit Hari Ini
        $revenueToday = Transaction::whereDate('created_at', $today)
            ->where('trx_status', 'Sukses')
            ->sum('total_price');
            
        $profitToday = Transaction::whereDate('created_at', $today)
            ->where('trx_status', 'Sukses')
            ->sum('profit');

        // 3. Produk Info
        $totalProducts = Product::count();
        $activeProducts = Product::where('status', 'active')->count();

        // 4. Data untuk Grafik (7 Hari Terakhir)
        $chartData = Transaction::selectRaw('DATE(created_at) as date, SUM(total_price) as total')
            ->where('trx_status', 'Sukses')
            ->whereDate('created_at', '>=', now()->subDays(6))
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        // 5. Transaksi Terbaru
        $recentTransactions = Transaction::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('pages.admin.dashboard', compact(
            'totalUsers', 'userDiff', 'todayUsers',
            'totalTransactions', 'pendingTransactions',
            'revenueToday', 'profitToday',
            'totalProducts', 'activeProducts',
            'chartData', 'recentTransactions'
        ));
    }
}
