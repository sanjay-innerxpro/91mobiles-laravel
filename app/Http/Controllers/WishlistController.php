<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class WishlistController extends Controller
{
    public function index(): View
    {
        $wishlists = auth()->user()->wishlists()->with('product')->paginate(12);
        return view('wishlist', ['wishlists' => $wishlists]);
    }

    public function add(Product $product): RedirectResponse
    {
        auth()->user()->wishlists()->firstOrCreate(['product_id' => $product->id]);
        return back()->with('success', 'Product added to wishlist');
    }

    public function remove(Product $product): RedirectResponse
    {
        auth()->user()->wishlists()->where('product_id', $product->id)->delete();
        return back()->with('success', 'Product removed from wishlist');
    }
}
