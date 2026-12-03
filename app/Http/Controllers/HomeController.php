<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $products = Product::with(['umkm', 'category'])
            ->where('status', 'published')
            ->latest()
            ->take(8)
            ->get();

        return view('home', compact('categories', 'products'));
    }
}
