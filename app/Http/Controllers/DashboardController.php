<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'stats' => [
                'revenue' => Sale::sum('total_price'),
                'sales' => Sale::count(),
                'products' => Product::count(),
                'customers' => Customer::count(),
                'staff' => User::count(),
                'lowStock' => Product::where('stock_quantity', '<=', 5)->count(),
            ],
            'recentSales' => Sale::with(['product', 'customer', 'staff'])->latest()->limit(6)->get(),
            'lowStockProducts' => Product::where('stock_quantity', '<=', 5)->orderBy('stock_quantity')->limit(5)->get(),
        ]);
    }
}
