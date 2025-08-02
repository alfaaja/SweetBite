<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products' => Product::count(),
            'available_products' => Product::where('is_available', true)->count(),
            'total_categories' => Category::count(),
            'total_users' => User::where('role', 'user')->count(),
        ];

        $recentProducts = Product::with('category')->latest()->take(5)->get();
        $popularCategories = Category::withCount('products')
            ->orderBy('products_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentProducts', 'popularCategories'));
    }
}
