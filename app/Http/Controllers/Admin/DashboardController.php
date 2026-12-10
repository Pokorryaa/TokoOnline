<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $revenue = (int) Order::query()
            ->whereIn('status', ['diproses', 'dikirim', 'selesai'])
            ->sum('total');
        $totalOrders = Order::query()->count();
        $pendingVerification = Order::query()->where('status', 'menunggu_verifikasi')->count();
        $totalProducts = Product::query()->where('is_active', true)->count();
        $lowStockCount = Product::query()->where('is_active', true)->where('stock', '<=', 5)->count();
        $totalCustomers = User::query()->where('role', 'customer')->count();

        $recentOrders = Order::query()
            ->with('user')
            ->latest('id')
            ->limit(8)
            ->get();

        $lowStockProducts = Product::query()
            ->where('is_active', true)
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->limit(6)
            ->get();

        $statusCounts = Order::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(fn ($total) => (int) $total)
            ->all();

        return view('admin.dashboard', compact(
            'revenue',
            'totalOrders',
            'pendingVerification',
            'totalProducts',
            'lowStockCount',
            'totalCustomers',
            'recentOrders',
            'lowStockProducts',
            'statusCounts'
        ));
    }
}
