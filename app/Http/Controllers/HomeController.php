<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featured_products = Product::where('is_featured', true)->limit(8)->get();
        $categories = Category::limit(12)->get();
        return view('index', [
            'featured_products' => $featured_products,
            'categories' => $categories,
        ]);
    }

    public function indexSecond(): View
    {
        $featured_products = Product::where('is_featured', true)->limit(8)->get();
        return view('index-second-home', ['featured_products' => $featured_products]);
    }

    public function indexThird(): View
    {
        $featured_products = Product::where('is_featured', true)->limit(8)->get();
        return view('index-third-home', ['featured_products' => $featured_products]);
    }

    public function indexAlternate(): View
    {
        $featured_products = Product::where('is_featured', true)->limit(8)->get();
        return view('index-01-02', ['featured_products' => $featured_products]);
    }
}
