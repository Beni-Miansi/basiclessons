<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'products'        => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'categories'      => Category::count(),
            'users'           => User::count(),
            'out_of_stock'    => Product::where('stock', 0)->count(),
            'featured'        => Product::where('is_featured', true)->count(),
            'orders_total'    => Order::count(),
            'orders_pending'  => Order::where('status', 'pending')->count(),
            'revenue'         => Order::where('payment_status', 'paid')->sum('total'),
            'reviews_pending' => Review::pending()->count(),
        ];

        $latestProducts   = Product::with('category')->latest()->take(5)->get();
        $lowStockProducts = Product::where('stock', '<=', 5)->where('stock', '>', 0)
            ->with('category')->orderBy('stock')->take(5)->get();

        $latestOrders = Order::with('user')->latest()->take(5)->get();

        // Revenus des 6 derniers mois (pour Chart.js)
        $revenueChart = Order::where('payment_status', 'paid')
            ->where('created_at', '>=', now()->subMonths(6)->startOfMonth())
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total) as total'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Préparer les données pour le graphique (6 mois glissants)
        $months = collect(range(5, 0))->map(function ($i) use ($revenueChart) {
            $date  = now()->subMonths($i);
            $found = $revenueChart->first(fn ($r) => $r->month == $date->month && $r->year == $date->year);
            return [
                'label'   => $date->translatedFormat('M Y'),
                'revenue' => $found ? round($found->total, 2) : 0,
                'orders'  => $found ? $found->count : 0,
            ];
        });

        return view('admin.dashboard', compact(
            'stats', 'latestProducts', 'lowStockProducts', 'latestOrders', 'months'
        ));
    }
}
