<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// Home Routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/home-fullwidth', [PageController::class, 'homeFullwidth'])->name('home-fullwidth');
Route::get('/home-second', [PageController::class, 'homeSecond'])->name('home-second');
Route::get('/home-third', [PageController::class, 'homeThird'])->name('home-third');
Route::get('/magazine', [PageController::class, 'magazine'])->name('magazine');

// Comparison Product Routes
Route::get('/compare-products', [PageController::class, 'compareProducts'])->name('compare-products');
Route::get('/compare-products-single', [PageController::class, 'compareProductsSingle'])->name('compare-products-single');
Route::get('/compare-products-market', [PageController::class, 'compareProductsMarket'])->name('compare-products-market');

// Shop Routes
Route::get('/shop', [PageController::class, 'shop'])->name('shop');
Route::get('/shop-right', [PageController::class, 'shopRight'])->name('shop-right');
Route::get('/shop-left-full', [PageController::class, 'shopLeftFull'])->name('shop-left-full');
Route::get('/shop-right-full', [PageController::class, 'shopRightFull'])->name('shop-right-full');

// Product Routes
Route::get('/product-details', [PageController::class, 'productDetails'])->name('product-details');
Route::get('/product-details-v2', [PageController::class, 'productDetailsV2'])->name('product-details-v2');
Route::get('/product-details-scroll', [PageController::class, 'productDetailsScroll'])->name('product-details-scroll');
Route::get('/product-history', [PageController::class, 'productHistory'])->name('product-history');
Route::get('/product-review', [PageController::class, 'productReview'])->name('product-review');

// Review Routes
Route::get('/review-left', [PageController::class, 'reviewLeft'])->name('review-left');
Route::get('/review-right', [PageController::class, 'reviewRight'])->name('review-right');

// Blog Routes
Route::get('/blog-full', [PageController::class, 'blogFull'])->name('blog-full');
Route::get('/blog-two', [PageController::class, 'blogTwo'])->name('blog-two');
Route::get('/blog-three', [PageController::class, 'blogThree'])->name('blog-three');
Route::get('/blog-four', [PageController::class, 'blogFour'])->name('blog-four');
Route::get('/blog-four-left', [PageController::class, 'blogFourLeft'])->name('blog-four-left');
Route::get('/blog-four-right', [PageController::class, 'blogFourRight'])->name('blog-four-right');
Route::get('/blog-single', [PageController::class, 'blogSingle'])->name('blog-single');
Route::get('/blog-single-add', [PageController::class, 'blogSingleAdd'])->name('blog-single-add');

// Other Routes
Route::get('/wishlist', [PageController::class, 'wishlist'])->name('wishlist');
Route::get('/coupon', [PageController::class, 'coupon'])->name('coupon');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/conditions', [PageController::class, 'conditions'])->name('conditions');
Route::get('/404', [PageController::class, 'notFound'])->name('404');
Route::get('/coming-soon', [PageController::class, 'comingSoon'])->name('coming-soon');

// Component Routes
Route::get('/components-blog', [PageController::class, 'componentBlog'])->name('components-blog');
Route::get('/components-cta', [PageController::class, 'componentCTA'])->name('components-cta');
Route::get('/components-carousel', [PageController::class, 'componentCarousel'])->name('components-carousel');
Route::get('/components-compare', [PageController::class, 'componentCompare'])->name('components-compare');
Route::get('/components-footer', [PageController::class, 'componentFooter'])->name('components-footer');
Route::get('/components-counter', [PageController::class, 'componentCounter'])->name('components-counter');
Route::get('/components-product', [PageController::class, 'componentProduct'])->name('components-product');
Route::get('/components-review', [PageController::class, 'componentReview'])->name('components-review');
Route::get('/components-service', [PageController::class, 'componentService'])->name('components-service');
Route::get('/components-widget-1', [PageController::class, 'componentWidget1'])->name('components-widget-1');
Route::get('/components-widget-2', [PageController::class, 'componentWidget2'])->name('components-widget-2');
Route::get('/components-widget-3', [PageController::class, 'componentWidget3'])->name('components-widget-3');
Route::get('/components-widget-4', [PageController::class, 'componentWidget4'])->name('components-widget-4');
Route::get('/components-widget-5', [PageController::class, 'componentWidget5'])->name('components-widget-5');
Route::get('/components-widget-6', [PageController::class, 'componentWidget6'])->name('components-widget-6');
Route::get('/components-social', [PageController::class, 'componentSocial'])->name('components-social');
Route::get('/components-subscribe', [PageController::class, 'componentSubscribe'])->name('components-subscribe');
