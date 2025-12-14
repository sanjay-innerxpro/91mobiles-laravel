<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    // Home Pages
    public function home(): View
    {
        return view('index');
    }

    public function homeFullwidth(): View
    {
        return view('index-01-02');
    }

    public function homeSecond(): View
    {
        return view('index-second-home');
    }

    public function homeThird(): View
    {
        return view('index-third-home');
    }

    public function magazine(): View
    {
        return view('magazine');
    }

    // Comparison Products
    public function compareProducts(): View
    {
        return view('compare-products');
    }

    public function compareProductsSingle(): View
    {
        return view('compare-products-single');
    }

    public function compareProductsMarket(): View
    {
        return view('compare-products-choose-market');
    }

    // Shop Pages
    public function shop(): View
    {
        return view('shop-left-sidebar');
    }

    public function shopRight(): View
    {
        return view('shop-right-sidebar');
    }

    public function shopLeftFull(): View
    {
        return view('shop-left-sidebar-full-grid');
    }

    public function shopRightFull(): View
    {
        return view('shop-right-sidebar-full-grid');
    }

    // Product Pages
    public function productDetails(): View
    {
        return view('product-details');
    }

    public function productDetailsV2(): View
    {
        return view('product-details-scroll');
    }

    public function productDetailsScroll(): View
    {
        return view('product-details-scroll');
    }

    public function productHistory(): View
    {
        return view('product-details-review-history');
    }

    public function productReview(): View
    {
        return view('product-details-single-review');
    }

    // Review Pages
    public function reviewLeft(): View
    {
        return view('review-left-sidebar');
    }

    public function reviewRight(): View
    {
        return view('review-right-sidebar');
    }

    // Blog Pages
    public function blogFull(): View
    {
        return view('blog-full-grid');
    }

    public function blogTwo(): View
    {
        return view('blog-two-grid');
    }

    public function blogThree(): View
    {
        return view('blog-three-grid');
    }

    public function blogFour(): View
    {
        return view('blog-four-grid');
    }

    public function blogFourLeft(): View
    {
        return view('blog-four-grid-left-sidebar');
    }

    public function blogFourRight(): View
    {
        return view('blog-four-grid-right-sidebar');
    }

    public function blogSingle(): View
    {
        return view('single-blog-with');
    }

    public function blogSingleAdd(): View
    {
        return view('single-blog-with-add');
    }

    // Other Pages
    public function wishlist(): View
    {
        return view('wishlist');
    }

    public function coupon(): View
    {
        return view('coupon');
    }

    public function contact(): View
    {
        return view('contact-us');
    }

    public function conditions(): View
    {
        return view('conditions');
    }

    public function notFound(): View
    {
        return view('404');
    }

    public function comingSoon(): View
    {
        return view('coming-soon');
    }

    // Component Pages
    public function componentBlog(): View
    {
        return view('components-blog');
    }

    public function componentCTA(): View
    {
        return view('components-cta');
    }

    public function componentCarousel(): View
    {
        return view('components-carousel');
    }

    public function componentCompare(): View
    {
        return view('components-compare');
    }

    public function componentFooter(): View
    {
        return view('components-footer');
    }

    public function componentCounter(): View
    {
        return view('components-counter');
    }

    public function componentProduct(): View
    {
        return view('components-product');
    }

    public function componentReview(): View
    {
        return view('components-review');
    }

    public function componentService(): View
    {
        return view('components-service');
    }

    public function componentWidget1(): View
    {
        return view('components-widget-1');
    }

    public function componentWidget2(): View
    {
        return view('components-widget-2');
    }

    public function componentWidget3(): View
    {
        return view('components-widget-3');
    }

    public function componentWidget4(): View
    {
        return view('components-widget-4');
    }

    public function componentWidget5(): View
    {
        return view('components-widget-5');
    }

    public function componentWidget6(): View
    {
        return view('components-widget-6');
    }

    public function componentSocial(): View
    {
        return view('components-social');
    }

    public function componentSubscribe(): View
    {
        return view('components-subscribe');
    }
}
