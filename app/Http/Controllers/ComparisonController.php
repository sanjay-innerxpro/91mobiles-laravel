<?php

namespace App\Http\Controllers;

use App\Models\Comparison;
use App\Models\Product;
use Illuminate\View\View;
use Illuminate\Http\Request;

class ComparisonController extends Controller
{
    public function index(): View
    {
        $comparisons = Comparison::paginate(12);
        return view('compare-products', ['comparisons' => $comparisons]);
    }

    public function create(): View
    {
        $products = Product::limit(20)->get();
        return view('compare-products-choose-market', ['products' => $products]);
    }

    public function show(Comparison $comparison): View
    {
        $products = $comparison->products();
        return view('compare-products-single', [
            'comparison' => $comparison,
            'products' => $products,
        ]);
    }
}
