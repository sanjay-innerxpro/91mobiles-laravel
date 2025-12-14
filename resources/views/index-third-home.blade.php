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
                            <div id="department-list" class="department-list">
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
                       <div class="account-section d-md-block d-lg-none">
								<button class="btn btn-primary" data-toggle="modal" data-target=".bd-example-modal-lg2">
									<i class="fa fa-sign-in" aria-hidden="true"></i><span>Login/Register</span> 
								</button>
                                
				        </div>
                        <div class="serch-wrapper">
                            <div class="search">
                                <input class="search-input" placeholder="Search" type="text">
                                <a href="javascript:void(0)"><i class="fa fa-search"></i></a>
                            </div>
                        </div>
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
    <section id="main-slider-section">
    	<div id="main-slider" class="slider-bg2  owl-carousel owl-theme product-review slider-cat">
			<div class="item d-flex  slider-bg align-items-center">
				<div class="container-fluid">
					<div class="row justify-content-end">
					
						<div class="slider-text col-sm-6  col-xl-4   col-md-6 order-2 order-sm-1">
							<h6 class="sub-title">Choose your favourite market</h6>
							<h1 class="slider-title"><strong class="highlights-text">Compare</strong> Best Prices</h1>
							<p class="slider-content">Grabe it hurry.</p>
							<a href="{{ route('shop') }}" class="btn btn-primary wd-shop-btn slider-btn">
								Go to store <i class="fa fa-arrow-right" aria-hidden="true"></i>
							</a>
						</div>
						<div class="col-sm-6  col-md-6 col-xl-6 order-1 order-sm-2 slider-img">
						    <img src="{{ asset('img/slider-img/slider3.png') }} alt="">
						</div>
					</div>
				</div>
			</div>
           <div class="item d-flex  slider-bg align-items-center">
				<div class="container-fluid">
					<div class="row justify-content-end">
						<div class="slider-text  col-sm-6 col-xl-4    col-md-6">
							<h6 class="sub-title">Choose your favourite market</h6>
							<h1 class="slider-title"><strong class="highlights-text">Compare</strong> Best Prices</h1>
							<p class="slider-content">Grabe it hurry.</p>
							<a href="{{ route('shop') }}" class="btn btn-primary wd-shop-btn slider-btn">
								Go to store <i class="fa fa-arrow-right" aria-hidden="true"></i>
							</a>
						</div>
						<div class="col-sm-6 col-md-6 col-xl-6  slider-img fadeInDown animated">
						    <img src="{{ asset('img/slider-img/slider4.png') }} alt="">
						</div>
					</div>
				</div>
			</div>
    	</div>
    </section>

	<!-- =========================
        Choose Category
    ============================== -->
    <section id="choose-category">
    	<div class="container-fluid custom-width">
    		<div class="choose-category-area-box">
	    		<div class="row">
					<div class="col-md-12 text-center">
						<h2 class="choose-category-main-title">Recent Product Comparison</h2>
					</div>
	    			<div class="col-sm-6 col-md-4 col-lg-3 choose-category-box wow fadeIn animated" data-wow-delay="300ms">
						<div class="d-flex justify-content-start align-items-center">
		    				<div class="category-info">
								<h6 class="choose-category-title">Laptops</h6>
	    						<div class="choose-category-content">
									<p>Compare and buy best Branded
									laptops from online store</p>
	    						</div>
	    						<a href="#" class="badge badge-light choose-category-link">Check best price list</a>
		    				</div>
		    				<div class="category-img">
		    					<a href="{{ route('shop') }}"><img class="img-fluid" src="{{ asset('img/categories/categories-img-4.jpg') }} alt=""></a>
		    				</div>
						</div>
						<span class="wd-border-bottom" style="background: #ff8a80"></span>
	    			</div>
	    			<div class="col-sm-6 col-md-4 col-lg-3 choose-category-box wow fadeIn animated" data-wow-delay="600ms">
						<div class="d-flex justify-content-start align-items-center">
		    				<div class="category-info">
								<h6 class="choose-category-title">Laptops</h6>
	    						<div class="choose-category-content">
									<p>Compare and buy best Branded
									laptops from online store</p>
	    						</div>
	    						<a href="#" class="badge badge-light choose-category-link">Check best price list</a>
		    				</div>
		    				<div class="category-img">
		    					<a href="{{ route('shop') }}"><img class="img-fluid" src="{{ asset('img/categories/categories-img-5.jpg') }} alt=""></a>
		    				</div>
						</div>
						<span class="wd-border-bottom" style="background: #8899f9"></span>
	    			</div>
	    			<div class="col-sm-6 col-md-4 col-lg-3 choose-category-box wow fadeIn animated" data-wow-delay="900ms">
						<div class="d-flex justify-content-start align-items-center">
		    				<div class="category-info">
								<h6 class="choose-category-title">Laptops</h6>
	    						<div class="choose-category-content">
									<p>Compare and buy best Branded
									laptops from online store</p>
	    						</div>
	    						<a href="#" class="badge badge-light choose-category-link">Check best price list</a>
		    				</div>
		    				<div class="category-img">
		    					<a href="{{ route('shop') }}"><img class="img-fluid" src="{{ asset('img/categories/categories-img-6.jpg') }} alt=""></a>
		    				</div>
						</div>
						<span class="wd-border-bottom" style="background: #84ffff"></span>
	    			</div>
	    			<div class="col-sm-6 col-md-4 col-lg-3 choose-category-box wow fadeIn animated" data-wow-delay="1200ms">
						<div class="d-flex justify-content-start align-items-center">
		    				<div class="category-info">
								<h6 class="choose-category-title">Laptops</h6>
	    						<div class="choose-category-content">
									<p>Compare and buy best Branded
									laptops from online store</p>
	    						</div>
	    						<a href="#" class="badge badge-light choose-category-link">Check best price list</a>
		    				</div>
		    				<div class="category-img">
		    					<a href="{{ route('shop') }}"><img class="img-fluid" src="{{ asset('img/categories/categories-img-7.jpg') }} alt=""></a>
		    				</div>
						</div>
						<span class="wd-border-bottom" style="background: #ff9e80"></span>
	    			</div>
	    			<div class="col-sm-6 col-md-4 col-lg-3 choose-category-box wow fadeIn animated" data-wow-delay="0ms">
						<div class="d-flex justify-content-start align-items-center">
		    				<div class="category-info">
								<h6 class="choose-category-title">Laptops</h6>
	    						<div class="choose-category-content">
									<p>Compare and buy best Branded
									laptops from online store</p>
	    						</div>
	    						<a href="#" class="badge badge-light choose-category-link">Check best price list</a>
		    				</div>
		    				<div class="category-img">
		    					<a href="{{ route('shop') }}"><img class="img-fluid" src="{{ asset('img/categories/categories-img-8.jpg') }} alt=""></a>
		    				</div>
						</div>
						<span class="wd-border-bottom" style="background: #ea80fc"></span>
	    			</div>
	    			<div class="col-sm-6 col-md-4 col-lg-3 choose-category-box wow fadeIn animated" data-wow-delay="0ms">
						<div class="d-flex justify-content-start align-items-center">
		    				<div class="category-info">
								<h6 class="choose-category-title">Laptops</h6>
	    						<div class="choose-category-content">
									<p>Compare and buy best Branded
									laptops from online store</p>
	    						</div>
	    						<a href="#" class="badge badge-light choose-category-link">Check best price list</a>
		    				</div>
		    				<div class="category-img">
		    					<a href="{{ route('shop') }}"><img class="img-fluid" src="{{ asset('img/categories/categories-img-9.jpg') }} alt=""></a>
		    				</div>
						</div>
						<span class="wd-border-bottom" style="background: #84ffff"></span>
	    			</div>
	    			<div class="col-sm-6 col-md-4 col-lg-3 choose-category-box wow fadeIn animated" data-wow-delay="0ms">
						<div class="d-flex justify-content-start align-items-center">
		    				<div class="category-info">
								<h6 class="choose-category-title">Laptops</h6>
	    						<div class="choose-category-content">
									<p>Compare and buy best Branded
									laptops from online store</p>
	    						</div>
	    						<a href="#" class="badge badge-light choose-category-link">Check best price list</a>
		    				</div>
		    				<div class="category-img">
		    					<a href="{{ route('shop') }}"><img class="img-fluid" src="{{ asset('img/categories/categories-img-12.jpg') }} alt=""></a>
		    				</div>
						</div>
						<span class="wd-border-bottom" style="background: #ffd740"></span>
	    			</div>
	    			<div class="col-sm-6 col-md-4 col-lg-3 choose-category-box wow fadeIn animated" data-wow-delay="0ms">
						<div class="d-flex justify-content-start align-items-center">
		    				<div class="category-info">
								<h6 class="choose-category-title">Laptops</h6>
	    						<div class="choose-category-content">
									<p>Compare and buy best Branded
									laptops from online store</p>
	    						</div>
	    						<a href="#" class="badge badge-light choose-category-link">Check best price list</a>
		    				</div>
		    				<div class="category-img">
		    					<a href="{{ route('shop') }}"><img class="img-fluid" src="{{ asset('img/categories/categories-img-13.jpg') }} alt=""></a>
		    				</div>
						</div>
						<span class="wd-border-bottom" style="background: #a788ff"></span>
	    			</div>
	    			<div class="col-sm-6 col-md-4 col-lg-3 choose-category-box wow fadeIn animated" data-wow-delay="0ms">
						<div class="d-flex justify-content-start align-items-center">
		    				<div class="category-info">
								<h6 class="choose-category-title">Laptops</h6>
	    						<div class="choose-category-content">
									<p>Compare and buy best Branded
									laptops from online store</p>
	    						</div>
	    						<a href="#" class="badge badge-light choose-category-link">Check best price list</a>
		    				</div>
		    				<div class="category-img">
		    					<a href="{{ route('shop') }}"><img class="img-fluid" src="{{ asset('img/categories/categories-img-14.jpg') }} alt=""></a>
		    				</div>
						</div>
						<span class="wd-border-bottom" style="background: #ff8a80"></span>
	    			</div>
	    			<div class="col-sm-6 col-md-4 col-lg-3 choose-category-box wow fadeIn animated" data-wow-delay="0ms">
						<div class="d-flex justify-content-start align-items-center">
		    				<div class="category-info">
								<h6 class="choose-category-title">Laptops</h6>
	    						<div class="choose-category-content">
									<p>Compare and buy best Branded
									laptops from online store</p>
	    						</div>
	    						<a href="#" class="badge badge-light choose-category-link">Check best price list</a>
		    				</div>
		    				<div class="category-img">
		    					<a href="{{ route('shop') }}"><img class="img-fluid" src="{{ asset('img/categories/categories-img-15.jpg') }} alt=""></a>
		    				</div>
						</div>
						<span class="wd-border-bottom" style="background: #8c9eff"></span>
	    			</div>
	    			<div class="col-sm-6 col-md-4 col-lg-3 choose-category-box wow fadeIn animated" data-wow-delay="0ms">
						<div class="d-flex justify-content-start align-items-center">
		    				<div class="category-info">
								<h6 class="choose-category-title">Laptops</h6>
	    						<div class="choose-category-content">
									<p>Compare and buy best Branded
									laptops from online store</p>
	    						</div>
	    						<a href="#" class="badge badge-light choose-category-link">Check best price list</a>
		    				</div>
		    				<div class="category-img">
		    					<a href="{{ route('shop') }}"><img class="img-fluid" src="{{ asset('img/categories/categories-img-16.jpg') }} alt=""></a>
		    				</div>
						</div>
						<span class="wd-border-bottom" style="background: #84ffff"></span>
	    			</div>
	    			<div class="col-sm-6 col-md-4 col-lg-3 choose-category-box wow fadeIn animated" data-wow-delay="0ms">
						<div class="d-flex justify-content-start align-items-center">
		    				<div class="category-info">
								<h6 class="choose-category-title">Laptops</h6>
	    						<div class="choose-category-content">
									<p>Compare and buy best Branded
									laptops from online store</p>
	    						</div>
	    						<a href="#" class="badge badge-light choose-category-link">Check best price list</a>
		    				</div>
		    				<div class="category-img">
		    					<a href="{{ route('shop') }}"><img class="img-fluid" src="{{ asset('img/categories/categories-img-17.jpg') }} alt=""></a>
		    				</div>
						</div>
						<span class="wd-border-bottom" style="background: #ff9e80"></span>
	    			</div>
	    			<div class="col-sm-6 col-md-4 col-lg-3 choose-category-box wow fadeIn animated" data-wow-delay="0ms">
						<div class="d-flex justify-content-start align-items-center">
		    				<div class="category-info">
								<h6 class="choose-category-title">Laptops</h6>
	    						<div class="choose-category-content">
									<p>Compare and buy best Branded
									laptops from online store</p>
	    						</div>
	    						<a href="#" class="badge badge-light choose-category-link">Check best price list</a>
		    				</div>
		    				<div class="category-img">
		    					<a href="{{ route('shop') }}"><img class="img-fluid" src="{{ asset('img/categories/categories-img-18.jpg') }} alt=""></a>
		    				</div>
						</div>
						<span class="wd-border-bottom" style="background: #ea80fc"></span>
	    			</div>
	    			<div class="col-sm-6 col-md-4 col-lg-3 choose-category-box wow fadeIn animated" data-wow-delay="0ms">
						<div class="d-flex justify-content-start align-items-center">
		    				<div class="category-info">
								<h6 class="choose-category-title">Laptops</h6>
	    						<div class="choose-category-content">
									<p>Compare and buy best Branded
									laptops from online store</p>
	    						</div>
	    						<a href="#" class="badge badge-light choose-category-link">Check best price list</a>
		    				</div>
		    				<div class="category-img">
		    					<a href="{{ route('shop') }}"><img class="img-fluid" src="{{ asset('img/categories/categories-img-19.jpg') }} alt=""></a>
		    				</div>
						</div>
						<span class="wd-border-bottom" style="background: #90a4ae"></span>
	    			</div>
	    			<div class="col-sm-6 col-md-4 col-lg-3 choose-category-box wow fadeIn animated" data-wow-delay="0ms">
						<div class="d-flex justify-content-start align-items-center">
		    				<div class="category-info">
								<h6 class="choose-category-title">Laptops</h6>
	    						<div class="choose-category-content">
									<p>Compare and buy best Branded
									laptops from online store</p>
	    						</div>
	    						<a href="#" class="badge badge-light choose-category-link">Check best price list</a>
		    				</div>
		    				<div class="category-img">
		    					<a href="{{ route('shop') }}"><img class="img-fluid" src="{{ asset('img/categories/categories-img-6.jpg') }} alt=""></a>
		    				</div>
						</div>
						<span class="wd-border-bottom" style="background: #98e389"></span>
	    			</div>
	    			<div class="col-sm-6 col-md-4 col-lg-3 choose-category-box wow fadeIn animated" data-wow-delay="0ms">
						<div class="d-flex justify-content-start align-items-center">
		    				<div class="category-info">
								<h6 class="choose-category-title">Laptops</h6>
	    						<div class="choose-category-content">
									<p>Compare and buy best Branded
									laptops from online store</p>
	    						</div>
	    						<a href="#" class="badge badge-light choose-category-link">Check best price list</a>
		    				</div>
		    				<div class="category-img">
		    					<a href="{{ route('shop') }}"><img class="img-fluid" src="{{ asset('img/categories/categories-img-14.jpg') }} alt=""></a>
		    				</div>
						</div>
						<span class="wd-border-bottom" style="background: #a788ff"></span>
	    			</div>
	    		</div>
    		</div>
    	</div>
    </section>


	<!-- =========================
        Amazon Top Deals
    ============================== -->
	<section id="recent-product" class="recent-pro-2">
    	<div class="container-fluid custom-width">
    		<div class="row">
    			<div class="col-md-12 text-center">
    				<h2 class="recent-product-title">Recent Product Comparison</h2>
    			</div>

				<div class="col-md-12">
					<div class="row">
						<div class="col-12 col-md-12 col-lg-4 col-xl-2">
							<div class="wd-amazon-product">
								<!-- <h4>Amazon Top Deals</h4> -->
							</div>
						</div>
						<div class="col-md-12 col-lg-8">
							<ul class="nav nav-tabs wd-amazon-product-tabs " id="myTab-recent" role="tablist">
								<li class="nav-item">
									<a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-expanded="true">Market 1</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="ebay-tab" data-toggle="tab" href="#ebay" role="tab" aria-controls="ebay">Market 2</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="Elipkart-tab" data-toggle="tab" href="#Elipkart" role="tab" aria-controls="Elipkart">Market 3</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="aliexpress-tab" data-toggle="tab" href="#aliexpress" role="tab" aria-controls="aliexpress">Market 4</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="alibaba-tab" data-toggle="tab" href="#alibaba" role="tab" aria-controls="alibaba">Market 5</a>
								</li>
							</ul>
						</div>
					</div>
					<div class="tab-content" id="myTabContent-recent">
						<div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
							<div class="wd-amazon-product tab-inner-title">
								<h4>Market 1 Top Deals</h4>
							</div>
							<div class="row">
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">												
												<img src="{{ asset('img/product-img/th-product-img-1.jpg') }}" class="img-fluid" alt="recent-product img">
												<div class="recent-product-overlay text-center">
													<div class="compare-btn">
														<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
													</div>
													<div class='countdown' data-date="2018-12-31"></div>
												</div>
											</div>

				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6  col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-2.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-3.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-4.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-5.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-2.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-7.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-8.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-9.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-11.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-11.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-1.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-2.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-3.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-4.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-5.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-4.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-7.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
							</div>
						</div>
						<div class="tab-pane fade" id="ebay" role="tabpanel" aria-labelledby="ebay-tab">
							<div class="wd-amazon-product tab-inner-title">
								<h4>Market 2 Top Deals</h4>
							</div>
							<div class="row">
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-5.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>

				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-6.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-7.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-11.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-5.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-6.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-7.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-8.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-9.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-10.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-11.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-1.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-2.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-3.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-4.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-5.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-6.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-7.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
							</div>
						</div>
						<div class="tab-pane fade" id="Elipkart" role="tabpanel" aria-labelledby="Elipkart-tab">
							<div class="wd-amazon-product tab-inner-title">
								<h4>Market 3 Top Deals</h4>
							</div>
							<div class="row">
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-1.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>

				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-2.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-3.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-4.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-5.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-6.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-7.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-8.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-9.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-10.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-11.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-1.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-2.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-3.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-4.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-5.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-6.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-7.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
							</div>
						</div>
						<div class="tab-pane fade" id="aliexpress" role="tabpanel" aria-labelledby="aliexpress-tab">
							<div class="wd-amazon-product tab-inner-title">
								<h4>Market 4 Top Deals</h4>
							</div>
							<div class="row">
				    			<div class="col-12 col-sm-6 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-5.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>

				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-6.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-7.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-11.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-5.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-6.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-7.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-8.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-9.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-10.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-11.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-1.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-2.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-3.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-4.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-5.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-6.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-7.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
							</div>
						</div>
						<div class="tab-pane fade" id="alibaba" role="tabpanel" aria-labelledby="alibaba-tab">
							<div class="wd-amazon-product tab-inner-title">
								<h4>Market 5 Top Deals</h4>
							</div>
							<div class="row">
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-5.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>

				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-6.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-7.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-11.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-5.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-6.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-7.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-8.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-9.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-10.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-11.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-1.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-2.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-3.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-4.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-5.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-6.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
				    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
				    				<div class="recent-product-box wow fadeInUp animated" data-wow-delay="0ms">
				    					<div class="recent-product-img">
											<div class="product-img">
												
													<img src="{{ asset('img/product-img/th-product-img-7.jpg') }}" class="img-fluid" alt="recent-product img">
													<div class="recent-product-overlay text-center">
														<div class="compare-btn">
															<button type="button" class="btn btn-primary btn-sm third-home-quick-viwe" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
														</div>
														<div class='countdown' data-date="2018-12-31"></div>
													</div>
												
											</div>
				    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
				    						<div class="recent-product-info">
					    						<div class="d-flex justify-content-between">
					    							<div class="recent-price">
					    								$40.30 - $40.30
					    							</div>
					    							<div class="recente-product-categories">
					    								Phones
					    							</div>
					    						</div>
					    						<div class="recente-product-content">
													<a href="{{ route('product-details') }}">Phone 550 and  Scorebox  review example</a>
					    						</div>
				    							<div class="recent-product-meta-link">
				    								<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i><strong>4.5</strong></a>
				    								<a href="#">
				    									<img src="{{ asset('img/product-img/compare.png') }} alt="">
				    									<img class="compare-white" src="{{ asset('img/product-img/compare-white.png') }} alt="">
				    								</a>
				    								<a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>145</a>
				    							</div>
				    						</div>
				    					</div>
				    				</div>
				    			</div>
							</div>
						</div>
					</div>
				</div>
    		</div>
    	</div>
    </section>
	<div class="product-view-modal modal fade bd-example-modal-lg-product-1" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">

		    <!-- ====================================
		        Product Details Gallery Section
		    ========================================= -->
			<div class="row">
				<div class="product-gallery col-12 col-md-12 col-lg-6">
				    <!-- ====================================
				        Single Product Gallery Section
				    ========================================= -->
				    <div class="row">
						<div class="col-md-12 product-slier-details">
							<div id="product-view-model" class="product-view owl-carousel owl-theme">
							    <div class="item">
							    	<img src="{{ asset('img/product-img/product-view-img-1.jpg') }}" class="img-fluid" alt="Product Img">
							    </div>
							    <div class="item">
							    	<img src="{{ asset('img/product-img/product-view-img-2.jpg') }}" class="img-fluid" alt="Product Img">
							    </div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-6 col-12 col-md-12 col-lg-6">
					<div class="product-details-gallery">
						<div class="list-group">
							<h4 class="list-group-item-heading product-title">
								Vigo SP111-31N-P2GH Spin 1
							</h4>
							<div class="media">
								<div class="media-left media-middle">
									<div class="rating">
										<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
										<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
										<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
										<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
									</div>
								</div>
								<div class="media-body">
									<p>3.7/5 <span class="product-ratings-text"> -1747 Ratings</span></p>
								</div>
							</div>
						</div>
						<div class="list-group content-list">
							<p><i class="fa fa-dot-circle-o" aria-hidden="true"></i> 100% Original product</p>
							<p><i class="fa fa-dot-circle-o" aria-hidden="true"></i> Manufacturer Warranty</p>
						</div>
					</div>
					<div class="product-store row">
						<div class="col-12 product-store-box">
							<div class="row">
								<div class="col-3 p0 store-border-img">
									<img src="{{ asset('img/product-store/product-store-img1.jpg') }}" class="figure-img img-fluid" alt="Product Img">
								</div>
								<div class="col-5 store-border-price text-center">
									<div class="price">
										<p>$234</p>
									</div>
								</div>
								<div class="col-4 store-border-button">
									<a href="#" class="btn btn-primary wd-shop-btn pull-right">
										Buy it now
									</a>
								</div>
							</div>
						</div>
						<div class="col-12 product-store-box">
							<div class="row">
								<div class="col-3 p0 store-border-img">
									<img src="{{ asset('img/product-store/product-store-img2.jpg') }}" class="figure-img img-fluid" alt="Product Img">
								</div>
								<div class="col-5 store-border-price text-center">
									<div class="price">
										<p>$535</p>
									</div>
								</div>
								<div class="col-4 store-border-button">
									<a href="#" class="btn btn-primary wd-shop-btn pull-right red-bg">
										Buy it now
									</a>
								</div>
							</div>
						</div>
						<div class="col-12 product-store-box">
							<div class="row">
								<div class="col-3 p0 store-border-img">
									<img src="{{ asset('img/product-store/product-store-img3.jpg') }}" class="figure-img img-fluid" alt="Product Img">
								</div>
								<div class="col-5 store-border-price">
									<span class="badge badge-secondary wd-badge text-uppercase">Best</span>
									<div class="price text-center">
										<p>$198</p>
									</div>
								</div>
								<div class="col-4 store-border-button">
									<a href="#" class="btn btn-primary wd-shop-btn pull-right orange-bg">
										Buy it now
									</a>
								</div>
							</div>
						</div>
						<div class="col-12 product-store-box">
							<div class="row">
								<div class="col-3 p0 store-border-img">
									<img src="{{ asset('img/product-store/product-store-img4.jpg') }}" class="figure-img img-fluid" alt="Product Img">
								</div>
								<div class="col-5 store-border-price text-center">
									<div class="price">
										<p>$634</p>
									</div>
								</div>
								<div class="col-4 store-border-button">
									<a href="#" class="btn btn-primary wd-shop-btn pull-right green-bg">
										Buy it now
									</a>
								</div>
							</div>
						</div>
						<div class="col-12 product-store-box">
							<div class="row">
								<div class="col-3 p0 store-border-img">
									<img src="{{ asset('img/product-store/product-store-img5.jpg') }}" class="figure-img img-fluid" alt="Product Img">
								</div>
								<div class="col-5 store-border-price text-center">
									<div class="price">
										<p>$234</p>
									</div>
								</div>
								<div class="col-4 store-border-button">
									<a href="#" class="btn btn-primary wd-shop-btn pull-right blue-bg">
										Buy it now
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>



			</div>
		</div>
	</div>


    <!-- =========================
        Review Section
    ============================== -->
    <section id="review" class="bg-image">
    	<div class="container-fluid custom-width">
    		<div class="row">
    			<div class="col-md-12">
					<h2 class="review-title">
						Check <span>REVIEW</span> With <span>BLURB</span> Theme to make <br>
						Best <span>Revenue.</span>
					</h2>
    			</div>
    			<div class="col-12 col-md-12 col-lg-7 col-xl-12">
					<div class="test-slider-up owl-carousel owl-theme row wow fadeInRight animated" data-wow-delay="300ms">
					    <div class="item">
							<ul class="list-unstyled review-list">
							  <li class="media">
								<div class="media">
									<img class="d-flex mr-3" src="{{ asset('img/review/th-review-author-img-1.png') }} alt="Generic placeholder image">
									<div class="media-body">
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										</div>
										<p class="review-content">
											<i class="fa fa-quote-left" aria-hidden="true"></i>Great theme, I had to build a site in a hurry.<i class="fa fa-quote-right" aria-hidden="true"></i>
										</p>
									</div>
								</div>
							  </li>
							  <li class="media">
								<div class="media">
									<img class="d-flex mr-3" src="{{ asset('img/review/th-review-author-img-2.png') }} alt="Generic placeholder image">
									<div class="media-body">
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										</div>
										<p class="review-content">
											<i class="fa fa-quote-left" aria-hidden="true"></i>Great theme, I had to build a site in a hurry.<i class="fa fa-quote-right" aria-hidden="true"></i>
										</p>
									</div>
								</div>
							  </li>
							  <li class="media">
								<div class="media">
									<img class="d-flex mr-3" src="{{ asset('img/review/th-review-author-img-3.png') }} alt="Generic placeholder image">
									<div class="media-body">
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										</div>
										<p class="review-content">
											<i class="fa fa-quote-left" aria-hidden="true"></i>Great theme, I had to build a site in a hurry.<i class="fa fa-quote-right" aria-hidden="true"></i>
										</p>
									</div>
								</div>
							  </li>
							  <li class="media">
								<div class="media">
									<img class="d-flex mr-3" src="{{ asset('img/review/th-review-author-img-4.png') }} alt="Generic placeholder image">
									<div class="media-body">
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										</div>
										<p class="review-content">
											<i class="fa fa-quote-left" aria-hidden="true"></i>Great theme, I had to build a site in a hurry.<i class="fa fa-quote-right" aria-hidden="true"></i>
										</p>
									</div>
								</div>
							  </li>
							</ul>
					    </div>
					    <div class="item">
							<ul class="list-unstyled review-list">
							  <li class="media">
								<div class="media">
									<img class="d-flex mr-3" src="{{ asset('img/review/th-review-author-img-1.png') }} alt="Generic placeholder image">
									<div class="media-body">
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										</div>
										<p class="review-content">
											<i class="fa fa-quote-left" aria-hidden="true"></i>Great theme, I had to build a site in a hurry.<i class="fa fa-quote-right" aria-hidden="true"></i>
										</p>
									</div>
								</div>
							  </li>
							  <li class="media">
								<div class="media">
									<img class="d-flex mr-3" src="{{ asset('img/review/th-review-author-img-2.png') }} alt="Generic placeholder image">
									<div class="media-body">
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										</div>
										<p class="review-content">
											<i class="fa fa-quote-left" aria-hidden="true"></i>Great theme, I had to build a site in a hurry.<i class="fa fa-quote-right" aria-hidden="true"></i>
										</p>
									</div>
								</div>
							  </li>
							  <li class="media">
								<div class="media">
									<img class="d-flex mr-3" src="{{ asset('img/review/th-review-author-img-3.png') }} alt="Generic placeholder image">
									<div class="media-body">
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										</div>
										<p class="review-content">
											<i class="fa fa-quote-left" aria-hidden="true"></i>Great theme, I had to build a site in a hurry.<i class="fa fa-quote-right" aria-hidden="true"></i>
										</p>
									</div>
								</div>
							  </li>
							  <li class="media">
								<div class="media">
									<img class="d-flex mr-3" src="{{ asset('img/review/th-review-author-img-4.png') }} alt="Generic placeholder image">
									<div class="media-body">
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										</div>
										<p class="review-content">
											<i class="fa fa-quote-left" aria-hidden="true"></i>Great theme, I had to build a site in a hurry.<i class="fa fa-quote-right" aria-hidden="true"></i>
										</p>
									</div>
								</div>
							  </li>
							</ul>
					    </div>
					</div>
    			</div>
    		</div>
    	</div>
    </section>

	<!-- =========================
        Best Rated Items
    ============================== -->
    <section id="best-rated">
    	<div class="container-fluid custom-width">
    		<div class="row">
    			<div class="col-md-12">
    				<div class="text-left best-rated-title">
    					<h4>Best Rated Items</h4>
    				</div>
    				<div class="col-md-12 wow fadeInUp animated" data-wow-delay="300ms">
    				<div class="row">
	    				<div class="col-12 col-sm-6 col-md-6 col-xl-3 p0">
	    					<div class="bast-rated-box">
								<div class="media">
									<a href="{{ route('product-details') }}"><img class="d-flex mr-3" src="{{ asset('img/best-rated/best-reted-img.jpg') }} alt="Generic placeholder image"></a>
									<div class="media-body">
										<strong class="price">$50.00 - $60.00</strong>
										<p class="rated-content">Echo Dot ( 2nd Generation )</p>
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										</div>
									</div>
								</div>
	    					</div>
	    				</div>
	    				<div class="col-12 col-sm-6 col-md-6 col-xl-3 p0">
	    					<div class="bast-rated-box">
								<div class="media">
									<a href="{{ route('product-details') }}"><img class="d-flex mr-3" src="{{ asset('img/best-rated/best-reted-img-2.jpg') }} alt="Generic placeholder image"></a>
									<div class="media-body">
										<strong class="price">$50.00 - $60.00</strong>
										<p class="rated-content">Echo Dot ( 2nd Generation )</p>
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										</div>
									</div>
								</div>
	    					</div>
	    				</div>
	    				<div class="col-12 col-sm-6 col-md-6 col-xl-3 p0">
	    					<div class="bast-rated-box">
								<div class="media">
									<a href="{{ route('product-details') }}"><img class="d-flex mr-3" src="{{ asset('img/best-rated/best-reted-img-3.jpg') }} alt="Generic placeholder image"></a>
									<div class="media-body">
										<strong class="price">$50.00 - $60.00</strong>
										<p class="rated-content">Echo Dot ( 2nd Generation )</p>
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										</div>
									</div>
								</div>
	    					</div>
	    				</div>
	    				<div class="col-12 col-sm-6 col-md-6 col-xl-3 p0">
	    					<div class="bast-rated-box">
								<div class="media">
									<a href="{{ route('product-details') }}"><img class="d-flex mr-3" src="{{ asset('img/best-rated/best-reted-img-4.jpg') }} alt="Generic placeholder image"></a>
									<div class="media-body">
										<strong class="price">$50.00 - $60.00</strong>
										<p class="rated-content">Echo Dot ( 2nd Generation )</p>
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										</div>
									</div>
								</div>
	    					</div>
	    				</div>
	    				<div class="col-12 col-sm-6 col-md-6 col-xl-3 p0">
	    					<div class="bast-rated-box">
								<div class="media">
									<a href="{{ route('product-details') }}"><img class="d-flex mr-3" src="{{ asset('img/best-rated/best-reted-img-5.jpg') }} alt="Generic placeholder image"></a>
									<div class="media-body">
										<strong class="price">$50.00 - $60.00</strong>
										<p class="rated-content">Echo Dot ( 2nd Generation )</p>
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										</div>
									</div>
								</div>
	    					</div>
	    				</div>
	    				<div class="col-12 col-sm-6 col-md-6 col-xl-3 p0">
	    					<div class="bast-rated-box">
								<div class="media">
									<a href="{{ route('product-details') }}"><img class="d-flex mr-3" src="{{ asset('img/best-rated/best-reted-img-6.jpg') }} alt="Generic placeholder image"></a>
									<div class="media-body">
										<strong class="price">$50.00 - $60.00</strong>
										<p class="rated-content">Echo Dot ( 2nd Generation )</p>
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										</div>
									</div>
								</div>
	    					</div>
	    				</div>
	    				<div class="col-12 col-sm-6 col-md-6 col-xl-3 p0">
	    					<div class="bast-rated-box">
								<div class="media">
									<a href="{{ route('product-details') }}"><img class="d-flex mr-3" src="{{ asset('img/best-rated/best-reted-img-7.jpg') }} alt="Generic placeholder image"></a>
									<div class="media-body">
										<strong class="price">$50.00 - $60.00</strong>
										<p class="rated-content">Echo Dot ( 2nd Generation )</p>
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										</div>
									</div>
								</div>
	    					</div>
	    				</div>
	    				<div class="col-12 col-sm-6 col-md-6 col-xl-3 p0">
	    					<div class="bast-rated-box">
								<div class="media">
									<a href="{{ route('product-details') }}"><img class="d-flex mr-3" src="{{ asset('img/best-rated/best-reted-img-8.jpg') }} alt="Generic placeholder image"></a>
									<div class="media-body">
										<strong class="price">$50.00 - $60.00</strong>
										<p class="rated-content">Echo Dot ( 2nd Generation )</p>
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										</div>
									</div>
								</div>
	    					</div>
	    				</div>
	    				<div class="col-12 col-sm-6 col-md-6 col-xl-3 p0">
	    					<div class="bast-rated-box">
								<div class="media">
									<a href="{{ route('product-details') }}"><img class="d-flex mr-3" src="{{ asset('img/best-rated/best-reted-img-9.jpg') }} alt="Generic placeholder image"></a>
									<div class="media-body">
										<strong class="price">$50.00 - $60.00</strong>
										<p class="rated-content">Echo Dot ( 2nd Generation )</p>
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										</div>
									</div>
								</div>
	    					</div>
	    				</div>
	    				<div class="col-12 col-sm-6 col-md-6 col-xl-3 p0">
	    					<div class="bast-rated-box">
								<div class="media">
									<a href="{{ route('product-details') }}"><img class="d-flex mr-3" src="{{ asset('img/best-rated/best-reted-img-10.jpg') }} alt="Generic placeholder image"></a>
									<div class="media-body">
										<strong class="price">$50.00 - $60.00</strong>
										<p class="rated-content">Echo Dot ( 2nd Generation )</p>
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										</div>
									</div>
								</div>
	    					</div>
	    				</div>
	    				<div class="col-12 col-sm-6 col-md-6 col-xl-3 p0">
	    					<div class="bast-rated-box">
								<div class="media">
									<a href="{{ route('product-details') }}"><img class="d-flex mr-3" src="{{ asset('img/best-rated/best-reted-img-11.jpg') }} alt="Generic placeholder image"></a>
									<div class="media-body">
										<strong class="price">$50.00 - $60.00</strong>
										<p class="rated-content">Echo Dot ( 2nd Generation )</p>
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										</div>
									</div>
								</div>
	    					</div>
	    				</div>
	    				<div class="col-12 col-sm-6 col-md-6 col-xl-3 p0">
	    					<div class="bast-rated-box">
								<div class="media">
									<a href="{{ route('product-details') }}"><img class="d-flex mr-3" src="{{ asset('img/best-rated/best-reted-img-12.jpg') }} alt="Generic placeholder image"></a>
									<div class="media-body">
										<strong class="price">$50.00 - $60.00</strong>
										<p class="rated-content">Echo Dot ( 2nd Generation )</p>
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
										</div>
									</div>
								</div>
	    					</div>
	    				</div>
    				</div>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>

	<!-- =========================
        Weekly Top News
    ============================== -->
    <section id="weekly-news">
    	<div class="container-fluid custom-width">
    		<div class="row">
    		    <div class="col-md-12 text-center">
					<h2 class="news-title">Weekly Top News</h2>
				</div>
    			<div class=" col-sm-6 col-md-6 col-xl-3 wow fadeInRight animated" data-wow-delay="300ms">
    				<div class="weekly-news-box">
						<figure class="figure">
							<div class="weekly-news-img text-left">
								<img src="{{ asset('img/weekly-news/weekly-news-img-1.jpg') }}" class="figure-img img-fluid rounded" alt="weekly-news-img">
								<div class="weekly-news-title">
									<a href="{{ route('blog-single') }}"><h4>Most wonderfull affiliate market theme and template BLURB</h4></a>
								</div>
							</div>
							<figcaption class="figure-caption">
								<div class="blog-meta container">
									<div class="row">
										<div class="col blog-meta-box">
											<a href="{{ route('blog-single') }}"><i class="fa fa-thumbs-up" aria-hidden="true"></i> Likes  115</a>
										</div>
										<div class="col blog-meta-box">
											<a href="{{ route('blog-single') }}"><i class="fa fa-commenting" aria-hidden="true"></i> Comments  59</a>
										</div>
										<div class="col blog-meta-box">
											<a href="{{ route('blog-single') }}"><i class="fa fa-share-alt-square" aria-hidden="true"></i> Share  20</a>
										</div>
									</div>
								</div>
								<div class="text-center">
									Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsum at, quibusdam ipsa tenetur possimus dignissimos vitae nesciunt laudantium laborum in iste eveniet reprehenderit maxime fVigoe culpa 
								</div>
								<a href="{{ route('blog-single') }}" class="badge badge-light wd-news-more-btn">Read More <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
							</figcaption>
						</figure>
						<div class="weekly-news-shape"></div>
    				</div>
    			</div>
    			<div class=" col-sm-6 col-md-6 col-xl-3 wow fadeInRight animated" data-wow-delay="600ms">
    				<div class="weekly-news-box">
						<figure class="figure">
							<div class="weekly-news-img text-left">
								<img src="{{ asset('img/weekly-news/weekly-news-img-2.jpg') }}" class="figure-img img-fluid rounded" alt="weekly-news-img">
								<div class="weekly-news-title">
									<a href="{{ route('blog-single') }}"><h4>Power is your hand if you get money making theme </h4></a>
								</div>
							</div>
							<figcaption class="figure-caption">
								<div class="blog-meta container">
									<div class="row">
										<div class="col blog-meta-box">
											<a href="{{ route('blog-single') }}"><i class="fa fa-thumbs-up" aria-hidden="true"></i> Likes  115</a>
										</div>
										<div class="col blog-meta-box">
											<a href="{{ route('blog-single') }}"><i class="fa fa-commenting" aria-hidden="true"></i> Comments  59</a>
										</div>
										<div class="col blog-meta-box">
											<a href="{{ route('blog-single') }}"><i class="fa fa-share-alt-square" aria-hidden="true"></i> Share  20</a>
										</div>
									</div>
								</div>
								<div class="text-center">
									Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsum at, quibusdam ipsa tenetur possimus dignissimos vitae nesciunt laudantium laborum in iste eveniet reprehenderit maxime fVigoe culpa 
								</div>
								<a href="{{ route('blog-single') }}" class="badge badge-light wd-news-more-btn">Read More <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
							</figcaption>
						</figure>
						<div class="weekly-news-shape"></div>
    				</div>
    			</div>
    			<div class=" col-sm-6 col-md-6 col-xl-3 wow fadeInRight animated" data-wow-delay="900ms">
    				<div class="weekly-news-box">
						<figure class="figure">
							<div class="weekly-news-img text-left">
								<img src="{{ asset('img/weekly-news/weekly-news-img-3.jpg') }}" class="figure-img img-fluid rounded" alt="weekly-news-img">
								<div class="weekly-news-title">
									<a href="{{ route('blog-single') }}"><h4>No need to develop online store if you have idea like BLURB</h4></a>
								</div>
							</div>
							<figcaption class="figure-caption">
								<div class="blog-meta container">
									<div class="row">
										<div class="col blog-meta-box">
											<a href="{{ route('blog-single') }}"><i class="fa fa-thumbs-up" aria-hidden="true"></i> Likes  115</a>
										</div>
										<div class="col blog-meta-box">
											<a href="{{ route('blog-single') }}"><i class="fa fa-commenting" aria-hidden="true"></i> Comments  59</a>
										</div>
										<div class="col blog-meta-box">
											<a href="{{ route('blog-single') }}"><i class="fa fa-share-alt-square" aria-hidden="true"></i> Share  20</a>
										</div>
									</div>
								</div>
								<div class="text-center">
									Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsum at, quibusdam ipsa tenetur possimus dignissimos vitae nesciunt laudantium laborum in iste eveniet reprehenderit maxime fVigoe culpa 
								</div>
								<a href="{{ route('blog-single') }}" class="badge badge-light wd-news-more-btn">Read More <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
							</figcaption>
						</figure>
						<div class="weekly-news-shape"></div>
    				</div>
    			</div>
    			<div class=" col-sm-6 col-md-6 col-xl-3 wow fadeInRight animated" data-wow-delay="1200ms">
    				<div class="weekly-news-box">
						<figure class="figure">
							<div class="weekly-news-img text-left">
								<img src="{{ asset('img/weekly-news/weekly-news-img-4.jpg') }}" class="figure-img img-fluid rounded" alt="weekly-news-img">
								<div class="weekly-news-title">
									<a href="{{ route('blog-single') }}"><h4>Money making is easy to get our themes with affiliate market idea</h4></a>
								</div>
							</div>
							<figcaption class="figure-caption">
								<div class="blog-meta container">
									<div class="row">
										<div class="col blog-meta-box">
											<a href="{{ route('blog-single') }}"><i class="fa fa-thumbs-up" aria-hidden="true"></i> Likes  115</a>
										</div>
										<div class="col blog-meta-box">
											<a href="{{ route('blog-single') }}"><i class="fa fa-commenting" aria-hidden="true"></i> Comments  59</a>
										</div>
										<div class="col blog-meta-box">
											<a href="{{ route('blog-single') }}"><i class="fa fa-share-alt-square" aria-hidden="true"></i> Share  20</a>
										</div>
									</div>
								</div>
								<div class="text-center">
									Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsum at, quibusdam ipsa tenetur possimus dignissimos vitae nesciunt laudantium laborum in iste eveniet reprehenderit maxime fVigoe culpa 
								</div>
								<a href="{{ route('blog-single') }}" class="badge badge-light wd-news-more-btn">Read More <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
							</figcaption>
						</figure>
						<div class="weekly-news-shape"></div>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>

    <!-- =========================
        Counter Section
    ============================== -->
    <section id="wd-counter" class=" wow bounceIn animated" data-wow-delay="300ms">
    	<div class="container-fluid custom-width text-center">
    		<div class="row">
    			<div class="col-6 col-sm-6 col-md-4 col-lg-2 wd-counter-box">
    				<img src="{{ asset('img/counter-img/counter-img-1.png') }} alt="counter-img">
    				<p><span class="counter">3000</span>+ Products</p>
    			</div>
    			<div class="col-6 col-sm-6 col-md-4 col-lg-2 wd-counter-box">
    				<img src="{{ asset('img/counter-img/counter-img-2.png') }} alt="counter-img">
    				<p><span class="counter">2600</span>+ Products</p>
    			</div>
    			<div class="col-6 col-sm-6 col-md-4 col-lg-2 wd-counter-box">
    				<img src="{{ asset('img/counter-img/counter-img-3.png') }} alt="counter-img">
    				<p><span class="counter">1465</span>+ Products</p>
    			</div>
    			<div class="col-6 col-sm-6 col-md-4 col-lg-2 wd-counter-box">
    				<img src="{{ asset('img/counter-img/counter-img-4.png') }} alt="counter-img">
    				<p><span class="counter">1200</span>+ Products</p>
    			</div>
    			<div class="col-6 col-sm-6 col-md-4 col-lg-2 wd-counter-box">
    				<img src="{{ asset('img/counter-img/counter-img-5.png') }} alt="counter-img">
    				<p><span class="counter">2400</span>+ Products</p>
    			</div>
    			<div class="col-6 col-sm-6 col-md-4 col-lg-2 wd-counter-box">
    				<img src="{{ asset('img/counter-img/counter-img-6.png') }} alt="counter-img">
    				<p><span class="counter">1600</span>+ Products</p>
    			</div>
    		</div>
    	</div>
    </section>

    <!-- =========================
        Footer Section
    ============================== -->
    
    <!-- =========================
        CopyRight
    ============================== -->
    <section class="copyright wow fadeInUp animated copyright-2" data-wow-delay="900ms">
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
    
    
    
    
    
    
    <!--  -->
@endsection


