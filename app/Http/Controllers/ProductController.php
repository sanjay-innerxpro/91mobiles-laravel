<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query();
        
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->paginate(12);
        
        return view('shop-left-sidebar', ['products' => $products]);
    }

    public function show(Product $product): View
    {
        $relatedProducts = Product::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->limit(6)
            ->get();
        
        return view('product-details', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    public function shopLeftSidebar(Request $request): View
    {
        $products = Product::paginate(12);
        return view('shop-left-sidebar', ['products' => $products]);
    }

    public function shopRightSidebar(Request $request): View
    {
        $products = Product::paginate(12);
        return view('shop-right-sidebar', ['products' => $products]);
    }

    public function shopLeftSidebarFullGrid(Request $request): View
    {
        $products = Product::paginate(12);
        return view('shop-left-sidebar-full-grid', ['products' => $products]);
    }

    public function shopRightSidebarFullGrid(Request $request): View
    {
        $products = Product::paginate(12);
        return view('shop-right-sidebar-full-grid', ['products' => $products]);
    }
}
