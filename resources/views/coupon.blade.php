@extends('layouts.app')

@section('content')
<!--[if lt IE 8]>
      <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
    <![endif]-->

    <div class="preloader"></div>

    <!-- =========================
        Header Top Section
    ============================== -->
    

    <!-- =========================
        Header Section
    ============================== -->
	

    <!-- =========================
        Header Section
    ============================== -->
	<section id="wd-header-2" class="wd-header-nav sticker-nav mob-sticky bg-orange">
		<div class="container-fluid custom-width">
			<div class="row">
                <div class="col-md-8 col-2 col-sm-6 col-md-4 d-block d-lg-none">
                    <div class="accordion-wrapper hide-sm-up">
                        <a href="#" class="mobile-open"><i class="fa fa-bars"></i></a>
                        <!--Mobile Menu start-->

                        <ul id="mobilemenu" class="accordion">
                           <!-- <li class="mob-logo"><a href="{{ route('home') }}"><img src="{{ asset('img/logo.png') }} alt=""></a></li>-->
                            <li><a class="closeme" href="#"><i class="fa fa-times"></i></a></li>
                            <li class="mob-logo"><a href="{{ route('home') }}"><img src="{{ asset('img/logo.png') }} alt=""></a></li>
                            
                            
                            <li>
                                <div class="link">Home<i class="fa fa-chevron-down"></i></div>
                                <ul class="submenu font-sky">
                                    <li><a href="{{ route('home') }}">Home one</a></li>
                                    <li><a href="{{ route('home-fullwidth') }}">Home one Fullwidth</a></li>
                                    <li><a href="{{ route('home-second') }}">Home two</a></li>
                                    <li><a href="{{ route('home-third') }}">Home three</a></li>
                                    <li><a href="{{ route('magazine') }}">Home Page Magazine </a></li>
                                </ul>
                            </li>
                            <li>
                                <div class="link">Comparison Product <i class="fa fa-chevron-down"></i></div>
                                <ul class="submenu font-sky">
                                    <li><a href="{{ route('compare-products') }}">Comparison Product</a></li>
                                    <li><a href="{{ route('compare-products-single') }}">Compare Products Single</a></li>
                                    <li><a href="{{ route('compare-products-market') }}">Compare Products Choose Market</a></li>
                                    
                                </ul>
                            </li>
                            <li>
                                <div class="link ">shop<i class="fa fa-chevron-down"></i></div>
                                <ul class="submenu">

                                    <li><a href="{{ route('shop') }}">Shop Page</a></li>
                                    <li><a href="{{ route('shop-right') }}">Shop Right Sidebar</a></li>
                                    <li><a href="{{ route('shop-left-full') }}">Shop Left Sidebar Full Grid</a></li>
                                    <li><a href="{{ route('shop-right-full') }}">Shop Right Sidebar Full Grid</a></li>
                                    <li><a href="{{ route('product-details') }}">Product Details</a></li>
                                    <li><a href="{{ route('product-details-v2') }}">Product Details v2</a></li>
                                    <li><a href="{{ route('wishlist') }}">Wishlist View</a></li>
                                </ul>
                            </li>

                            <li>
                                <div class="link">megamenu<i class="fa fa-chevron-down"></i></div>
                                <ul class="submenu ">
                                  <li><a href="{{ route('shop') }}">Visual Phones</a></li>
					              <li><a href="{{ route('shop') }}">Chinese phones</a></li>
					              <li><a href="{{ route('shop') }}">Google Phones</a></li>
					              <li><a href="{{ route('shop') }}">Video cameras</a></li>
					              <li><a href="{{ route('shop') }}">Top Cameras</a></li>
					              <li><a href="{{ route('shop') }}">Cheap Cameras</a></li>
					              <li><a href="{{ route('shop') }}">Best Cameras</a></li>
					              <li><a href="{{ route('shop') }}">Luxury Cameras</a></li>
					              <li><a href="{{ route('shop') }}">Simple Cameras</a></li>
                                  <li><a href="{{ route('shop') }}">Phone Electronice</a></li>
					              <li><a href="{{ route('shop') }}">Phone Appereances</a></li>
					              <li><a href="{{ route('shop') }}">Visual Phones</a></li>
					              <li><a href="{{ route('shop') }}">Chinese phones</a></li>
					              <li><a href="{{ route('shop') }}">Google Phones</a></li>
					              <li><a href="{{ route('shop') }}">Cheap Phones</a></li>
					              <li><a href="{{ route('shop') }}">Luxury phones</a></li>
					              <li><a href="{{ route('shop') }}">Simple phones</a></li>
                                  <li><a href="{{ route('shop') }}">Camera Electronice</a></li>
					              <li><a href="{{ route('shop') }}">Camera Appereances</a></li>
					              <li><a href="{{ route('shop') }}">DSLR</a></li>
					              <li><a href="{{ route('shop') }}">Video cameras</a></li>
					              <li><a href="{{ route('shop') }}">Top Cameras</a></li>
					              <li><a href="{{ route('shop') }}">Cheap Cameras</a></li>
					              <li><a href="{{ route('shop') }}">Best Cameras</a></li>
					              <li><a href="{{ route('shop') }}">Luxury Cameras</a></li>
					              <li><a href="{{ route('shop') }}">Simple Cameras</a></li>
                                </ul>
                                
                            </li>
                            <li>
                                <div class="link">Reviews<i class="fa fa-chevron-down"></i></div>
                                <ul class="submenu">
                                    <li><a href="{{ route('product-history') }}">Product History</a></li>
                                    <li><a href="{{ route('product-review') }}">Single Review</a></li>
                                    <li><a href="{{ route('review-left') }}">Review Left Sidebar</a></li>
                                    <li><a href="{{ route('review-right') }}">Review Right Sidebar</a></li>
                                </ul>
                            </li>
                            <li>
                                <div class="link">Blog<i class="fa fa-chevron-down"></i></div>
                                <ul class="submenu">
                                    <li><a href="{{ route('blog-full') }}">Blog Full Grid</a></li>
                                    <li><a href="{{ route('blog-two') }}">Blog Two Grid</a></li>
                                    <li><a href="{{ route('blog-three') }}">Blog Three Grid</a></li>
                                    <li><a href="{{ route('blog-four') }}">Blog Four Grid</a></li>
                                    <li><a href="{{ route('blog-four-left') }}">Blog Four Grid Left Sidebar</a></li>
                                    <li><a href="{{ route('blog-four-right') }}">Blog Four Grid Right Sidebar</a></li>
                                    <li><a href="{{ route('blog-single') }}">Single Blog</a></li>
                                    <li><a href="{{ route('blog-single-add') }}">Single Blog With Add</a></li>
                                </ul>
                            </li>
                            <li class="out-link"><a class="" href="{{ route('contact') }}">Contact</a></li>
                            <li class="out-link"><a class="" href="{{ route('coupon') }}">Coupon</a></li>

                        </ul>
                        <!--Mobile Menu end-->
                    </div>
                </div><!--Mobile menu end-->
                <div class="col-xl-3 d-none d-xl-block">
                        <div class="department" id="cat-department">
                            <img src="{{ asset('img/menu-bar.png') }} alt="menu-bar">
                            All Department
                            <div class="shape-img">
                                <img src="{{ asset('img/department-shape-img.png') }}" class="img-fluid" alt="department img">
                            </div>
                            <div id="department-list" class="department-list dn">
                                <ul class="list-group">
                                    <li class="list-group-item">
                                        <a href="#!">
                                            <div class="department-list-logo">
                                                <img src="{{ asset('img/department-img/department-img-1.png') }} alt="">
                                            </div>
                                            <span class="sub-list-main-menu">Furniture</span> <i class="fa fa-angle-right" aria-hidden="true"></i>
                                        </a>
                                        <div class="wd-sub-list">
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <h6 class="black-color wd-sub-list-title">Cameras and photos</h6>
                                                        <ul class="wd-sub-menu">
                                                            <li><a href="{{ route('shop') }}">Camera Electronice</a></li>
                                                            <li><a href="{{ route('shop') }}">Camera Appereances</a></li>
                                                            <li><a href="{{ route('shop') }}">DSLR</a></li>
                                                            <li><a href="{{ route('shop') }}">Video cameras</a></li>
                                                            <li><a href="{{ route('shop') }}">Top Cameras</a></li>
                                                            <li><a href="{{ route('shop') }}">Cheap Cameras</a></li>
                                                            <li><a href="{{ route('shop') }}">Best Cameras</a></li>
                                                            <li><a href="{{ route('shop') }}">Luxury Cameras</a></li>
                                                            <li><a href="{{ route('shop') }}">Simple Cameras</a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <h6 class="black-color wd-sub-list-title">Cameras and photos</h6>
                                                        <ul class="wd-sub-menu">
                                                            <li><a href="{{ route('shop') }}">Camera Electronice</a></li>
                                                            <li><a href="{{ route('shop') }}">Camera Appereances</a></li>
                                                            <li><a href="{{ route('shop') }}">DSLR</a></li>
                                                            <li><a href="{{ route('shop') }}">Video cameras</a></li>
                                                            <li><a href="{{ route('shop') }}">Top Cameras</a></li>
                                                            <li><a href="{{ route('shop') }}">Cheap Cameras</a></li>
                                                            <li><a href="{{ route('shop') }}">Best Cameras</a></li>
                                                            <li><a href="{{ route('shop') }}">Luxury Cameras</a></li>
                                                            <li><a href="{{ route('shop') }}">Simple Cameras</a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <h6 class="black-color wd-sub-list-title">Cameras and photos</h6>
                                                        <ul class="wd-sub-menu">
                                                            <li><a href="{{ route('shop') }}">Camera Electronice</a></li>
                                                            <li><a href="{{ route('shop') }}">Camera Appereances</a></li>
                                                            <li><a href="{{ route('shop') }}">DSLR</a></li>
                                                            <li><a href="{{ route('shop') }}">Video cameras</a></li>
                                                            <li><a href="{{ route('shop') }}">Top Cameras</a></li>
                                                            <li><a href="{{ route('shop') }}">Cheap Cameras</a></li>
                                                            <li><a href="{{ route('shop') }}">Best Cameras</a></li>
                                                            <li><a href="{{ route('shop') }}">Luxury Cameras</a></li>
                                                            <li><a href="{{ route('shop') }}">Simple Cameras</a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <a href="{{ route('product-details-v2') }}"><img src="{{ asset('img/department-img/department-sub-list-img-1.jpg') }}" class="department-sub-list-img" alt="department-sub-list-img"></a>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <a href="{{ route('product-details-v2') }}"><img src="{{ asset('img/department-img/department-sub-list-img-2.jpg') }}" class="department-sub-list-img" alt="department-sub-list-img"></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item"><a href="{{ route('product-details-v2') }}">
                                        <div class="department-list-logo">
                                            <img src="{{ asset('img/department-img/department-img-2.png') }} alt="">
                                        </div><span class="sub-list-main-menu">Household</span></a>
                                    </li>
                                    <li class="list-group-item"><a href="{{ route('product-details-v2') }}">
                                        <div class="department-list-logo">
                                            <img src="{{ asset('img/department-img/department-img-3.png') }} alt="">
                                        </div><span class="sub-list-main-menu">Clothes</span></a>
                                    </li>
                                    <li class="list-group-item"><a href="{{ route('product-details-v2') }}">
                                        <div class="department-list-logo">
                                            <img src="{{ asset('img/department-img/department-img-4.png') }} alt="">
                                        </div><span class="sub-list-main-menu">Accessories</span></a>
                                    </li>
                                    <li class="list-group-item"><a href="{{ route('product-details-v2') }}">
                                        <div class="department-list-logo">
                                            <img src="{{ asset('img/department-img/department-img-5.png') }} alt="">
                                        </div><span class="sub-list-main-menu">Electronics</span></a>
                                    </li>
                                    <li class="list-group-item"><a href="{{ route('product-details-v2') }}">
                                        <div class="department-list-logo">
                                            <img src="{{ asset('img/department-img/department-img-6.png') }} alt="">
                                        </div><span class="sub-list-main-menu">Corporate staff</span></a>
                                    </li>
                                    <li class="list-group-item"><a href="{{ route('product-details-v2') }}">
                                        <div class="department-list-logo">
                                            <img src="{{ asset('img/department-img/department-img-7.png') }} alt="">
                                        </div><span class="sub-list-main-menu">Sinking staff</span></a>
                                    </li>
                                    <li class="list-group-item"><a href="{{ route('product-details-v2') }}">
                                        <div class="department-list-logo">
                                            <img src="{{ asset('img/department-img/department-img-8.png') }} alt="">
                                        </div><span class="sub-list-main-menu">Plant</span></a>
                                    </li>
                                    <li class="list-group-item"><a href="{{ route('product-details-v2') }}">
                                        <div class="department-list-logo">
                                            <img src="{{ asset('img/department-img/department-img-9.png') }} alt="">
                                        </div><span class="sub-list-main-menu">Washing machine</span></a>
                                    </li>
                                    <li class="list-group-item"><a href="{{ route('product-details-v2') }}">
                                        <div class="department-list-logo">
                                            <img src="{{ asset('img/department-img/department-img-10.png') }} alt="">
                                        </div><span class="sub-list-main-menu">Winding staff</span></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                <div class="col-md-6 col-lg-10 col-xl-7 header-search-box d-none d-lg-block">
                    <div id="main-menu-2" class="main-menu-desktop no-border main-menu-sh">
                            <div class="menu-container wd-megamenu text-left">
                                <div class="menu">
                                    <ul class="wd-megamenu-ul">
                                        <li><a href="{{ route('home') }}" class="main-menu-list"><i class="fa fa-home" aria-hidden="true"></i> Home <i class="fa fa-angle-down angle-down" aria-hidden="true"></i></a>
                                            <ul class="single-dropdown">
                                                <li><a href="{{ route('home') }}">Home Page 1</a></li>
                                                <li><a href="{{ route('home-fullwidth') }}">Home page 1 Fullwidth</a></li>
                                                <li><a href="{{ route('home-second') }}">Home Page 2</a></li>
                                                <li><a href="{{ route('home-third') }}">Home Page 3</a></li>
                                                <li><a href="{{ route('magazine') }}">Home Page Magazine</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="{{ route('compare-products') }}" class="main-menu-list">Comparison Product <i class="fa fa-angle-down angle-down" aria-hidden="true"></i></a>
                                            <ul class="single-dropdown">
                                                <li><a href="{{ route('compare-products') }}">Comparison Product</a></li>
                                                <li><a href="{{ route('compare-products-single') }}">Compare Products Single</a></li>
                                                <li><a href="{{ route('compare-products-market') }}">Compare Products Choose Market</a></li>
                                                <li><a href="{{ route('contact') }}">Contact Us</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="{{ route('shop') }}" class="main-menu-list">Shop <i class="fa fa-angle-down angle-down" aria-hidden="true"></i></a>
                                            <ul class="single-dropdown">
                                                <li><a href="{{ route('shop') }}">Shop Page</a></li>
                                                <li><a href="{{ route('shop-right') }}">Shop Right Sidebar</a></li>
                                                <li><a href="{{ route('shop-left-full') }}">Shop Left Sidebar Full Grid</a></li>
                                                <li><a href="{{ route('shop-right-full') }}">Shop Right Sidebar Full Grid</a></li>
                                                <li><a href="{{ route('product-details') }}">Product Details</a></li>
                                                <li><a href="{{ route('product-details-v2') }}">Product Details v2</a></li>
                                                <li><a href="{{ route('wishlist') }}">Wishlist View</a></li>
                                            </ul>
                                        </li>
                                        <li class="pos-inherit"><a href="{{ route('shop') }}" class="main-menu-list ">Shortcode <i class="fa fa-angle-down angle-down" aria-hidden="true"></i></a>
                                    <ul class="single-dropdown megamenu">
                                        <li><a href="#" class="menu-subtitle">Shortcode One</a>
                                            <ul class="sub-menu-list">
                                                <li><a href="{{ route('components-blog') }}"><i class="fa fa-angle-double-right" aria-hidden="true"></i> components-blog</a></li>
                                                <li><a href="{{ route('components-cta') }}"><i class="fa fa-angle-double-right" aria-hidden="true"></i>components-cta</a></li>
                                                <li><a href="{{ route('components-carousel') }}"><i class="fa fa-angle-double-right" aria-hidden="true"></i>components-carousel</a></li>
                                                <li><a href="{{ route('components-compare') }}"><i class="fa fa-angle-double-right" aria-hidden="true"></i>components-compare</a></li>
                                                <li><a href="{{ route('components-footer') }}"><i class="fa fa-angle-double-right" aria-hidden="true"></i>components-footer</a></li>
                                                <li><a href="{{ route('components-counter') }}"><i class="fa fa-angle-double-right" aria-hidden="true"></i>Counter component</a></li>
                                                <li><a href="{{ route('404') }}"><i class="fa fa-angle-double-right" aria-hidden="true"></i>404 page</a></li>
                                                
                                            </ul>
                                        </li>
                                        <li><a href="#" class="menu-subtitle">Shortcode Two</a>
                                            <ul class="sub-menu-list">
                                                
                                                <li><a href="{{ route('components-product') }}"><i class="fa fa-angle-double-right" aria-hidden="true"></i>components-product</a></li>
                                                <li><a href="{{ route('components-review') }}"><i class="fa fa-angle-double-right" aria-hidden="true"></i>components-review</a></li>
                                                <li><a href="{{ route('components-service') }}"><i class="fa fa-angle-double-right" aria-hidden="true"></i>components-service</a></li>
                                                <li><a href="{{ route('components-widget-1') }}"><i class="fa fa-angle-double-right" aria-hidden="true"></i>components-widget-1</a></li>
                                                <li><a href="{{ route('components-social') }}"><i class="fa fa-angle-double-right" aria-hidden="true"></i>Social icons</a></li>
                                                <li><a href="{{ route('components-subscribe') }}"><i class="fa fa-angle-double-right" aria-hidden="true"></i>Newsletter subscription</a></li>
                                                <li><a href="{{ route('coming-soon') }}"><i class="fa fa-angle-double-right" aria-hidden="true"></i>Coming Soon</a></li>
                                                
                                            </ul>
                                        </li>
                                        <li><a href="#" class="menu-subtitle">Shortcode three</a>
                                            <ul class="sub-menu-list">
                                                <li><a href="{{ route('components-widget-2') }}"><i class="fa fa-angle-double-right" aria-hidden="true"></i>components-widget-2</a></li>
                                                <li><a href="{{ route('components-widget-3') }}"><i class="fa fa-angle-double-right" aria-hidden="true"></i>components-widget-3</a></li>
                                                <li><a href="{{ route('components-widget-4') }}"><i class="fa fa-angle-double-right" aria-hidden="true"></i>components-widget-4</a></li>
                                                <li><a href="{{ route('components-widget-5') }}"><i class="fa fa-angle-double-right" aria-hidden="true"></i>components-widget-5</a></li>
                                                <li><a href="{{ route('components-widget-6') }}"><i class="fa fa-angle-double-right" aria-hidden="true"></i>components-widget-6</a></li>
                                                
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="{{ route('product-details-v2') }}" class="add-img"><img src="{{ asset('img/nav-img-1.jpg') }}" class="figure-img img-fluid" alt="Product Img"></a>
                                            <a href="{{ route('product-details-v2') }}" class="add-img"><img src="{{ asset('img/nav-img-2.jpg') }}" class="figure-img img-fluid" alt="Product Img"></a>
                                        </li>
                                    </ul>
                                </li>
                                        <li><a href="{{ route('review-left') }}" class="main-menu-list">REVIEWS</a>
                                            <ul class="single-dropdown">
                                                <li><a href="{{ route('product-history') }}">Product History</a></li>
                                                <li><a href="{{ route('product-review') }}">Single Review</a></li>
                                                <li><a href="{{ route('review-left') }}">Review Left Sidebar</a></li>
                                                <li><a href="{{ route('review-right') }}">Review Right Sidebar</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="{{ route('blog-four-left') }}" class="main-menu-list">Blog</a>
                                            <ul class="single-dropdown">
                                                <li><a href="{{ route('blog-full') }}">Blog Full Grid</a></li>
                                                <li><a href="{{ route('blog-two') }}">Blog Two Grid</a></li>
                                                <li><a href="{{ route('blog-three') }}">Blog Three Grid</a></li>
                                                <li><a href="{{ route('blog-four') }}">Blog Four Grid</a></li>
                                                <li><a href="{{ route('blog-four-left') }}">Blog Four Grid Left Sidebar</a></li>
                                                <li><a href="{{ route('blog-four-right') }}">Blog Four Grid Right Sidebar</a></li>
                                                <li><a href="{{ route('blog-single') }}">Single Blog</a></li>
                                                <li><a href="{{ route('blog-single-add') }}">Single Blog With Add</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="{{ route('coupon') }}" class="main-menu-list">Coupon</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                </div>
                <div class="col-10 col-sm-6 col-md-4 col-lg-2 col-xl-2 text-right">
                        <!-- =========================
                             Cart Out 
                        ============================== -->

                    <div class="header-cart">
							    <a href="{{ route('coupon') }}" class="coupon-save"><i class="fa fa-star-o" aria-hidden="true"></i>
							    <span class="count">5</span>
							    </a>
							    
								<a class="header-wishlist" href="{{ route('wishlist') }}">
									<i class="fa fa-heart-o" aria-hidden="true"></i>
									<span class="count">8</span>
								</a>
								<div class="dropdown wd-compare-btn">
								  <button class="btn btn-secondary dropdown-toggle compare-btn" type="button" id="dropdownMenu2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								    <i class="fa fa-balance-scale"></i>

								  </button>
								  <span class="count">9</span>
								  <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenu2">
								  	<div class="wd-item-list">
									  	<div class="media">
											<img class="d-flex mr-3" src="{{ asset('img/cart-img-1.jpg') }} alt="cart-img">
											<div class="media-body">
												<h6 class="mt-0 list-group-title">Voyage Yoga Bag</h6>
												<div class="rating">
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
												</div>
												<div class="cart-price">$59</div>
											</div>
										</div>
									  	<div class="media">
											<img class="d-flex mr-3" src="{{ asset('img/cart-img-2.jpg') }} alt="cart-img">
											<div class="media-body">
												<h6 class="mt-0 list-group-title">Voyage Yoga Bag</h6>
												<div class="rating">
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
												</div>
												<div class="cart-price">$59</div>
											</div>
										</div>
									  	<div class="media">
											<img class="d-flex mr-3" src="{{ asset('img/cart-img-1.jpg') }} alt="cart-img">
											<div class="media-body">
												<h6 class="mt-0 list-group-title">Voyage Yoga Bag</h6>
												<div class="rating">
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
												</div>
												<div class="cart-price">$59</div>
											</div>
										</div>
									  	<div class="media">
											<img class="d-flex mr-3" src="{{ asset('img/cart-img-2.jpg') }} alt="cart-img">
											<div class="media-body">
												<h6 class="mt-0 list-group-title">Voyage Yoga Bag</h6>
												<div class="rating">
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
												</div>
												<div class="cart-price">$59</div>
											</div>
										</div>
									  	<div class="media">
											<img class="d-flex mr-3" src="{{ asset('img/cart-img-1.jpg') }} alt="cart-img">
											<div class="media-body">
												<h6 class="mt-0 list-group-title">Voyage Yoga Bag</h6>
												<div class="rating">
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
												</div>
												<div class="cart-price">$59</div>
											</div>
										</div>
									</div>
								  	<div class="media text-center">
										<a href="{{ route('compare-products') }}" class="btn btn-primary go-compare-page">Compare 
										<i class="fa fa-arrow-right" aria-hidden="true"></i></a>
									</div>
								  </div>
								</div>
							</div>

                </div>
			</div>
		</div>
	</section>

   


    <!-- =========================
        Slider Section
    ============================== -->
    <section id="main-slider-section" class="review-slider-section coupon-bc">
		<div class="container">
			<div class="review-search-slider-section row justify-content-center">
                <div class="col-12 col-lg-12">
                    <h1 class="review-slider-title">Blurb Coupon - Find Your Deal !</h1>
                    <p class="review-slider-subtitle">Check your coupon. Get your coupon. Deal smarter.</p>
                </div>
                <div class="col-12 col-lg-12 col-xl-12 coupon-page-search">
                   <div class="input-group wd-btn-group header-search-option">
                        <input class="form-control search-box" placeholder="Search product coupon" aria-label="Search for..." type="text">
                        <span class="input-group-btn">
                            <button class="btn btn-secondary wd-btn-search" type="button">
                                Search
                            </button>
                        </span>
                    </div>
                    <button type="button" class="btn btn-secondary coupon-btn " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Browse <i class="fa fa-angle-down" aria-hidden="true"></i></button>
                    <div class="dropdown-menu wd-dropdown-menu coupon-cat">
                        <div class="search-category">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="search-category-title">Cameras and photos</h6>
                                    <ul>
                                        <li><a href="#"><i class="fa fa-angle-double-right" aria-hidden="true"></i> Camera Electronice</a></li>
                                        <li><a href="#"><i class="fa fa-angle-double-right" aria-hidden="true"></i> Camera Appereances</a></li>
                                        <li><a href="#"><i class="fa fa-angle-double-right" aria-hidden="true"></i> DSLR</a></li>
                                        <li><a href="#"><i class="fa fa-angle-double-right" aria-hidden="true"></i> Video cameras</a></li>
                                        <li><a href="#"><i class="fa fa-angle-double-right" aria-hidden="true"></i> Top Cameras</a></li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="search-category-title">Cameras and photos</h6>
                                    <ul>
                                        <li><a href="#"><i class="fa fa-angle-double-right" aria-hidden="true"></i> Camera Electronice</a></li>
                                        <li><a href="#"><i class="fa fa-angle-double-right" aria-hidden="true"></i> Camera Appereances</a></li>
                                        <li><a href="#"><i class="fa fa-angle-double-right" aria-hidden="true"></i> DSLR</a></li>
                                        <li><a href="#"><i class="fa fa-angle-double-right" aria-hidden="true"></i> Video cameras</a></li>
                                        <li><a href="#"><i class="fa fa-angle-double-right" aria-hidden="true"></i> Top Cameras</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
			</div>
		</div>
    </section>
    
    
    <!-- =========================
        Logo slider section
    ============================== -->
    
    <section class="logo-sliderc">
        <div class="container-fluid custom-width">
            <div class="row">
                <div class="col-xl-12">
                    <div class="mark-logo-slider owl-carousel owl-theme">
                       <div class="sin-logo d-flex justify-content-center">
                           <a href="#"><img src="{{ asset('img/client/mar-logo1.png') }} alt=""></a>
                       </div>
                       <div class="sin-logo d-flex justify-content-center">
                           <a href="#"><img src="{{ asset('img/client/mar-logo2.png') }} alt=""></a>
                       </div>
                       <div class="sin-logo d-flex justify-content-center">
                           <a href="#"><img src="{{ asset('img/client/mar-logo3.png') }} alt=""></a>
                       </div>
                       <div class="sin-logo d-flex justify-content-center">
                           <a href="#"><img src="{{ asset('img/client/mar-logo4.png') }} alt=""></a>
                       </div>
                       <div class="sin-logo d-flex justify-content-center">
                           <a href="#"><img src="{{ asset('img/client/mar-logo5.png') }} alt=""></a>
                       </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- =========================
        Coupon section
    ============================== -->
    
    <section class="coupon-area">
        <div class="container-fluid custom-width">
            <div class="row">
                <div class="col-lg-9">
                    <!--Single coupon-->
                    <div class="sin-coupon row no-gutters">
                        <div class="col-sm-3 col-lg-2 col-xl-2">
                            <div class="coupon-img">
                                <span class="new">new</span>
                                <a href="#"><i class="fa fa-heart" aria-hidden="true"></i></a>
                                <img src="{{ asset('img/product-img/cimg1.png') }} alt="">
                            </div>
                        </div>
                        <div class="col-sm-9 col-lg-6 col-xl-7">
                            <div class="coupon-content">
                                <div class="rating">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                </div>
                                <h2>Up To 40% - 70% Off January Savings Event</h2>
                                <p>IMPRESSIVE SOUND QUALITY IS THE ULTIOAL & assive the  noise isolating, NOT active noise the world it cancellation(ANC).</p>
                                <span class="price">$159 - $ 250</span>
                            </div>
                        </div>
                        <div class="col-sm-12 col-lg-4 col-xl-3">
                            <div class="coupon-code">
                               <div class="sav-coupon-wrap">
                                   <a class="sav-coupon" href="#" data-toggle="tooltip" data-placement="top" title="Save Coupon">
<i class="fa fa-star-o" aria-hidden="true"></i></a>
                               </div>
                                <button type="button" class="coupon-hcode" data-toggle="modal" data-target=".bd-example-modal-lg-product-1">
                                     <span class="getcode">Get Code</span>
                                    <span class="hcode">FGGH</span>
                                </button>
                                <p>Expires 1/1/2018</p>
                             </div>
                        </div>
                    </div>
                    <!--Single coupon-->
                    <div class="sin-coupon row no-gutters">
                        <div class="col-sm-3 col-lg-2 col-xl-2">
                            <div class="coupon-img">
                                <span class="new">new</span>
                                <a href="#"><i class="fa fa-heart" aria-hidden="true"></i></a>
                                <img src="{{ asset('img/product-img/cimg2.png') }} alt="">
                            </div>
                        </div>
                        <div class="col-sm-9 col-lg-6 col-xl-7">
                            <div class="coupon-content">
                                <div class="rating">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                </div>
                                <h2>Up To 40% - 70% Off January Savings Event</h2>
                                <p>IMPRESSIVE SOUND QUALITY IS THE ULTIOAL & assive the  noise isolating, NOT active noise the world it cancellation(ANC).</p>
                                <span class="price">$159 - $ 250</span>
                            </div>
                        </div>
                        <div class="col-sm-12 col-lg-4 col-xl-3">
                            <div class="coupon-code">
                               <div class="sav-coupon-wrap">
                                   <a class="sav-coupon" href="#" data-toggle="tooltip" data-placement="top" title="Save Coupon">
<i class="fa fa-star-o" aria-hidden="true"></i></a>
                               </div>
                                <button type="button" class="coupon-hcode" data-toggle="modal" data-target=".bd-example-modal-lg-product-1">
                                     <span class="getcode">Get Code</span>
                                    <span class="hcode">FGGH</span>
                                </button>
                                <p>Expires 1/1/2018</p>
                             </div>
                        </div>
                    </div>
                    <!--Single coupon-->
                    <div class="sin-coupon row no-gutters">
                        <div class="col-sm-3 col-lg-2">
                            <div class="coupon-img">
                                <span class="new">new</span>
                                <a href="#"><i class="fa fa-heart" aria-hidden="true"></i></a>
                                <img src="{{ asset('img/product-img/cimg3.png') }} alt="">
                            </div>
                        </div>
                        <div class="col-sm-9 col-lg-6 col-xl-7">
                            <div class="coupon-content">
                                <div class="rating">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                </div>
                                <h2>Up To 40% - 70% Off January Savings Event</h2>
                                <p>IMPRESSIVE SOUND QUALITY IS THE ULTIOAL & assive the  noise isolating, NOT active noise the world it cancellation(ANC).</p>
                                <span class="price">$159 - $ 250</span>
                            </div>
                        </div>
                        <div class="col-sm-12 col-lg-4 col-xl-3">
                            <div class="coupon-code">
                               <div class="sav-coupon-wrap">
                                   <a class="sav-coupon" href="#" data-toggle="tooltip" data-placement="top" title="Save Coupon">
<i class="fa fa-star-o" aria-hidden="true"></i></a>
                               </div>
                                <button type="button" class="coupon-hcode" data-toggle="modal" data-target=".bd-example-modal-lg-product-1">
                                     <span class="getcode">Get Code</span>
                                    <span class="hcode">FGGH</span>
                                </button>
                                <p>Expires 1/1/2018</p>
                             </div>
                        </div>
                    </div>
                    <!--Single coupon-->
                    <div class="sin-coupon row no-gutters">
                        <div class="col-sm-3 col-lg-2">
                            <div class="coupon-img">
                                <span class="new">new</span>
                                <a href="#"><i class="fa fa-heart" aria-hidden="true"></i></a>
                                <img src="{{ asset('img/product-img/cimg4.png') }} alt="">
                            </div>
                        </div>
                        <div class="col-sm-9 col-lg-6 col-xl-7">
                            <div class="coupon-content">
                                <div class="rating">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                </div>
                                <h2>Up To 40% - 70% Off January Savings Event</h2>
                                <p>IMPRESSIVE SOUND QUALITY IS THE ULTIOAL & assive the  noise isolating, NOT active noise the world it cancellation(ANC).</p>
                                <span class="price">$159 - $ 250</span>
                            </div>
                        </div>
                        <div class="col-sm-12 col-lg-4 col-xl-3">
                            <div class="coupon-code">
                               <div class="sav-coupon-wrap">
                                   <a class="sav-coupon" href="#" data-toggle="tooltip" data-placement="top" title="Save Coupon">
<i class="fa fa-star-o" aria-hidden="true"></i></a>
                               </div>
                                <button type="button" class="coupon-hcode" data-toggle="modal" data-target=".bd-example-modal-lg-product-1">
                                     <span class="getcode">Get Code</span>
                                    <span class="hcode">FGGH</span>
                                </button>
                                <p>Expires 1/1/2018</p>
                             </div>
                        </div>
                    </div>
                    <!--Single coupon-->
                    <div class="sin-coupon row no-gutters">
                        <div class="col-sm-3 col-lg-2">
                            <div class="coupon-img">
                                <span class="new">new</span>
                                <a href="#"><i class="fa fa-heart" aria-hidden="true"></i></a>
                                <img src="{{ asset('img/product-img/cimg5.png') }} alt="">
                            </div>
                        </div>
                        <div class="col-sm-9 col-lg-6 col-xl-7">
                            <div class="coupon-content">
                                <div class="rating">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                </div>
                                <h2>Up To 40% - 70% Off January Savings Event</h2>
                                <p>IMPRESSIVE SOUND QUALITY IS THE ULTIOAL & assive the  noise isolating, NOT active noise the world it cancellation(ANC).</p>
                                <span class="price">$159 - $ 250</span>
                            </div>
                        </div>
                        <div class="col-sm-12 col-lg-4 col-xl-3">
                            <div class="coupon-code">
                               <div class="sav-coupon-wrap">
                                   <a class="sav-coupon" href="#" data-toggle="tooltip" data-placement="top" title="Save Coupon">
<i class="fa fa-star-o" aria-hidden="true"></i></a>
                               </div>
                                <button type="button" class="coupon-hcode" data-toggle="modal" data-target=".bd-example-modal-lg-product-1">
                                     <span class="getcode">Get Code</span>
                                    <span class="hcode">FGGH</span>
                                </button>
                                <p>Expires 1/1/2018</p>
                             </div>
                        </div>
                    </div>
                    <!--Single coupon-->
                    <div class="sin-coupon row no-gutters">
                        <div class="col-sm-3 col-lg-2">
                            <div class="coupon-img">
                                <span class="new">new</span>
                                <a href="#"><i class="fa fa-heart" aria-hidden="true"></i></a>
                                <img src="{{ asset('img/product-img/cimg1.png') }} alt="">
                            </div>
                        </div>
                        <div class="col-sm-9 col-lg-6 col-xl-7">
                            <div class="coupon-content">
                                <div class="rating">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                </div>
                                <h2>Up To 40% - 70% Off January Savings Event</h2>
                                <p>IMPRESSIVE SOUND QUALITY IS THE ULTIOAL & assive the  noise isolating, NOT active noise the world it cancellation(ANC).</p>
                                <span class="price">$159 - $ 250</span>
                            </div>
                        </div>
                        <div class="col-sm-12 col-lg-4 col-xl-3">
                            <div class="coupon-code">
                               <div class="sav-coupon-wrap">
                                   <a class="sav-coupon" href="#" data-toggle="tooltip" data-placement="top" title="Save Coupon">
<i class="fa fa-star-o" aria-hidden="true"></i></a>
                               </div>
                                <button type="button" class="coupon-hcode" data-toggle="modal" data-target=".bd-example-modal-lg-product-1">
                                     <span class="getcode">Get Code</span>
                                    <span class="hcode">FGGH</span>
                                </button>
                                <p>Expires 1/1/2018</p>
                             </div>
                        </div>
                    </div>
                    <!--Single coupon-->
                    <div class="sin-coupon row no-gutters">
                        <div class="col-sm-3 col-lg-2">
                            <div class="coupon-img">
                                <span class="new">new</span>
                                <a href="#"><i class="fa fa-heart" aria-hidden="true"></i></a>
                                <img src="{{ asset('img/product-img/cimg2.png') }} alt="">
                            </div>
                        </div>
                        <div class="col-sm-9 col-lg-6 col-xl-7">
                            <div class="coupon-content">
                                <div class="rating">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                </div>
                                <h2>Up To 40% - 70% Off January Savings Event</h2>
                                <p>IMPRESSIVE SOUND QUALITY IS THE ULTIOAL & assive the  noise isolating, NOT active noise the world it cancellation(ANC).</p>
                                <span class="price">$159 - $ 250</span>
                            </div>
                        </div>
                        <div class="col-sm-12 col-lg-4 col-xl-3">
                            <div class="coupon-code">
                               <div class="sav-coupon-wrap">
                                   <a class="sav-coupon" href="#" data-toggle="tooltip" data-placement="top" title="Save Coupon">
<i class="fa fa-star-o" aria-hidden="true"></i></a>
                               </div>
                                <button type="button" class="coupon-hcode" data-toggle="modal" data-target=".bd-example-modal-lg-product-1">
                                     <span class="getcode">Get Code</span>
                                    <span class="hcode">FGGH</span>
                                </button>
                                <p>Expires 1/1/2018</p>
                             </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="coupon-sidebar">
                       <!--Single coupon sidebar-->
                        <div class="coupon-sin-sidebar">
                            <h2>Propular Categories</h2>
                            <div class="csb-inner">
                                <form action="/action_page.php" method="get">
                                   <ul>
                                       <li><input type="checkbox" name="vehicle" value="Bike"><span class="pc">Software</span> <span class="pcn">{05}</span></li>
                                       <li><input type="checkbox" name="vehicle" value="Bike"><span class="pc">PC Accessories </span> <span class="pcn">{07}</span></li>
                                       <li><input type="checkbox" name="vehicle" value="Bike"><span class="pc">Business</span> <span class="pcn">{15}</span></li>
                                       <li><input type="checkbox" name="vehicle" value="Bike"><span class="pc">Entertainment</span> <span class="pcn">{02}</span></li>
                                       <li><input type="checkbox" name="vehicle" value="Bike"><span class="pc">Personal Care</span> <span class="pcn">{35}</span></li>
                                    </ul>
                                </form>
                            </div>
                        </div>
                        <!--Single coupon sidebar-->
                        <div class="coupon-sin-sidebar">
                            <h2>Newsletter</h2>
                            <div class="csb-inner">
                               <p>Don't miss to get discount</p>
                                <form action="/action_page.php" method="get">
                                    <input type="text" placeholder="Enter Your Email...">
                                    <input type="submit" value="subscribe">
                                   
                                </form>
                            </div>
                        </div>
                        <!--Single coupon sidebar-->
                        <div class="coupon-sin-sidebar">
                            <h2>Propular Store</h2>
                            <div class="csb-inner">
                                <form action="/action_page.php" method="get">
                                   <ul>
                                       <li><input type="checkbox" name="vehicle" value="Bike"><span class="pc">Marke 1</span> <span class="pcn">{09}</span></li>
                                       <li><input type="checkbox" name="vehicle" value="Bike"><span class="pc">Marke 2</span> <span class="pcn">{01}</span></li>
                                       <li><input type="checkbox" name="vehicle" value="Bike"><span class="pc">Marke 3</span> <span class="pcn">{08}</span></li>
                                       <li><input type="checkbox" name="vehicle" value="Bike"><span class="pc">Marke 4</span> <span class="pcn">{15}</span></li>
                                       <li><input type="checkbox" name="vehicle" value="Bike"><span class="pc">Marke 5</span> <span class="pcn">{25}</span></li>
                                    </ul>
                                </form>
                            </div>
                        </div>
                        
                        <!--Single coupon sidebar-->
                        <div class="coupon-sin-sidebar">
                            <h2>Advertisement</h2>
                            <div class="csb-inner">
                                <a href="#">
                                    <img src="{{ asset('img/product-img/Coupon-adv.jpg') }} alt="">
                                </a>
                            </div>
                        </div>
                        
                    </div>
                    
                </div>
            </div>
        </div>
    </section>
    
    <!--Coupon popup -->
    
	
	<!-- Modal -->
<div class="modal fade bd-example-modal-lg-product-1" id="exampleModalCenter" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="coupon-modal modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <p>Scribble Education Store: Save Up To 50% + Free Shipping</p>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="coupon-modal-body">
           <p class="deal-activity">DEAL ACTIVATED, NO COUPON CODE REQUIRED!</p>
           <div class="coupon-show">
              <p>msejdwsdisdfllkfosk</p>
              <a href="#">http://www.themeim.com/demo/blurb/</a>
           </div>
           <div class="coupon-feedback">
               <div class="smile-wrapper">
                   <ul class="smile">
                   <li><a href="#"><i class="fa fa-smile-o"></i></a></li>
                   <li><a href="#"><i class="fa fa-smile-o"></i></a></li>
                   <li><a href="#"><i class="fa fa-star-o"></i></a></li>
               </ul>
                <p>Did it work</p>
               </div>
               <a href="" class="mod-store-btn">Go to Store</a>
           </div>
           <div class="coupon-accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header" id="headingThree">
                            <h5 class="mb-0">
                                <button class="coupon-card-btn" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">Coupon details</button>
                            </h5>
                        </div>
                        <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
                            <div class="card-body coupon-card-body">
                                <h6>Copon Details :</h6>
                                <p>Enter this code at chackout get 40% discount for all printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
                                <span>Expired  Date :  01 / 02 / 2018</span>
                                <span>Submitted :  A week ago</span>
                            </div>
                        </div>
                    </div>
                </div>
           </div>
        </div>
      <div class="modal-footer">
        <div class="mf-left"> <i class="fa fa-signal" aria-hidden="true"></i>17548 People View This</div>
        <div class="mf-right">
            <ul class="coupon-soc">
                <li><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                <li><a href="#"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
                <li><a href="#"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                
            </ul>
        </div>
      </div>
    </div>
  </div>
</div>
	


	

    <!-- =========================
        Footer Section
    ============================== -->
    
    <!-- =========================
        CopyRight
    ============================== -->
    <section class="copyright wow fadeInUp animated" data-wow-delay="900ms">
	    <div class="container">
	    	<div class="row">
	    		<div class="col-md-6">
	    			<div class="copyright-text">
	    				<p class="text-uppercase">COPYRIGHT &copy; 2018</p><a class="created-by" href="http://themeim.com/">ThemeIM</a>
	    			</div>
	    		</div>
	    		<div class="col-md-6">
	    			<div class="brand-logo d-flex justify-content-start">
		    			<a href="#">
		    				<img src="{{ asset('img/social-media-img/brand-logo-1.jpg') }}" class="img-fluid" alt="Brand Logo">
		    			</a>
		    			<a href="#">
		    				<img src="{{ asset('img/social-media-img/brand-logo-2.jpg') }}" class="img-fluid" alt="Brand Logo">
		    			</a>
		    			<a href="#">
		    				<img src="{{ asset('img/social-media-img/brand-logo-3.jpg') }}" class="img-fluid" alt="Brand Logo">
		    			</a>
		    			<a href="#">
		    				<img src="{{ asset('img/social-media-img/brand-logo-4.jpg') }}" class="img-fluid" alt="Brand Logo">
		    			</a>
		    			<a href="#">
		    				<img src="{{ asset('img/social-media-img/brand-logo-5.jpg') }}" class="img-fluid" alt="Brand Logo">
		    			</a>
	    			</div>
	    		</div>
	    	</div>
	    </div>
	</section>



    <!-- =========================
    	Main Loding JS Script
    ============================== -->
@endsection


