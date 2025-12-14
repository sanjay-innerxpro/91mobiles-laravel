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
	<section id="wd-header-2" class="wd-header-nav sticker-nav mob-sticky">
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
                        <div class="department">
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
					
						<div class="slider-text order-2 order-sm-1 col-sm-6  col-xl-4   col-md-6">
							<h6 class="sub-title">Choose your favourite market</h6>
							<h1 class="slider-title"><strong class="highlights-text">Compare</strong> Best Prices</h1>
							<p class="slider-content">Grabe it hurry.</p>
							<a href="{{ route('shop') }}" class="btn btn-primary wd-shop-btn slider-btn">
								Go to store <i class="fa fa-arrow-right" aria-hidden="true"></i>
							</a>
						</div>
						<div class="col-sm-6 col-md-6  order-1 order-sm-2 col-xl-6 slider-img">
						    <img src="{{ asset('img/slider-img/slider3.png') }} alt="">
						</div>
					</div>
				</div>
			</div>
           <div class="item d-flex  slider-bg align-items-center">
				<div class="container-fluid">
					<div class="row justify-content-end">
						<div class="slider-text col-sm-6 col-xl-4  order-2 order-sm-1 col-md-6">
							<h6 class="sub-title">Choose your favourite market</h6>
							<h1 class="slider-title"><strong class="highlights-text">Compare</strong> Best Prices</h1>
							<p class="slider-content">Grabe it hurry.</p>
							<a href="{{ route('shop') }}" class="btn btn-primary wd-shop-btn slider-btn">
								Go to store <i class="fa fa-arrow-right" aria-hidden="true"></i>
							</a>
						</div>
						<div class="col-sm-6 col-md-6 col-xl-6  order-1 order-sm-2  slider-img fadeInDown animated">
						    <img src="{{ asset('img/slider-img/slider4.png') }} alt="">
						</div>
					</div>
				</div>
			</div>
    	</div>
    </section>

    <!-- =========================
        Service Section
    ============================== -->
    <section class="wd-service">
    	<div class="container-fluid custom-width">
    		<div class="row">
    			<div class="col-md-12 col-lg-4 col-xl-4 wow fadeIn animated" data-wow-delay="0.2s">
					<ul class="list-unstyled">
						<li class="media">
							<img class="d-flex mr-3" src="{{ asset('img/compare-icon.png') }} alt="compare-icon">
							<div class="media-body">
								<h5 class="wd-service-title mt-0 mb-1">Lets Compare</h5>
								<p>Choose your product with price comparisons make your best deal today</p>
							</div>
						</li>
					</ul>
    			</div>
    			<div class="col-md-12 col-lg-4 col-xl-4 wow fadeIn animated" data-wow-delay="0.4s">
					<ul class="list-unstyled">
						<li class="media">
							<img class="d-flex mr-3" src="{{ asset('img/review-icon.png') }} alt="compare-icon">
							<div class="media-body">
								<h5 class="wd-service-title mt-0 mb-1">Take Review</h5>
								<p>Choose your product with price comparisons make your best deal today</p>
							</div>
						</li>
					</ul>
    			</div>
    			<div class="col-md-12 col-lg-4 col-xl-4 wow fadeIn animated" data-wow-delay="0.6s">
					<ul class="list-unstyled">
						<li class="media">
							<img class="d-flex mr-3" src="{{ asset('img/store-icon.png') }} alt="compare-icon">
							<div class="media-body">
								<h5 class="wd-service-title mt-0 mb-1">Choose Multi-Vendor Store</h5>
								<p>Choose your product with price comparisons make your best deal today</p>
							</div>
						</li>
					</ul>
    			</div>
    		</div>
    	</div>
    </section>

    <!-- =========================
        Amazon Review Section
    ============================== -->
    <section id="amazon-review">
    	<div class="container-fluid custom-width">
    		<div class="amazon-review-box-area">
	    		<div class="row m0 justify-content-center ">
	    			<div class="col-md-12 p0 ">
	    				<div class="amazon-review-title">
	    					<h6>Market 1 Best review of the week</h6>
	    				</div>
	    			</div>
	    			<div class="col-12 col-md-6 col-lg-4 p0 amazon-review-box wow fadeIn animated" data-wow-delay="0.2s">
						<div class="media">
							<div class="row">
								<div class="col-sm-4 col-md-5">
									<img class="img-fluid" src="{{ asset('img/product-img/product-img-9.jpg') }} alt="Generic placeholder image">
								</div>
								<div class="col-sm-8 col-md-7 p0 d-flex align-items-center">
									<div class="amazon-review-box-content">
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
										</div>
										<h6 class="amazon-review-box-title">Mpow Bluetooth Headphones</h6>
										<p class="amazon-review-content">IMPRESSIVE SOUND QUALITY IS THE ULTIOAL &amp; assive noise isolating, NOT active noise cancellation(ANC).</p>
										<div class="price">
											<strong>$159 - $250</strong>
										</div>
										<a href="{{ route('product-details') }}" class="btn btn-primary amazon-details">Details <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
									</div>
								</div>
							</div>
						</div>
	    			</div>
	    			<div class="col-12 col-md-6 col-lg-4 p0 amazon-review-box wow fadeIn animated" data-wow-delay="0.4s">
						<div class="media">
							<div class="row">
								<div class="col-sm-4 col-md-5">
									<img class="img-fluid" src="{{ asset('img/product-img/product-img-22.jpg') }} alt="Generic placeholder image">
								</div>
								<div class="col-sm-8 col-md-7 p0 d-flex align-items-center">
									<div class="amazon-review-box-content">
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
										</div>
										<h6 class="amazon-review-box-title">New smartphone for your pocket</h6>
										<p class="amazon-review-content">IMPRESSIVE SOUND QUALITY IS THE ULTIOAL &amp; assive noise isolating, NOT active noise cancellation(ANC).</p>
										<div class="price">
											<strong>$120 - $150</strong>
										</div>
										<a href="{{ route('product-details') }}" class="btn btn-primary amazon-details">Details <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
									</div>
								</div>
							</div>
						</div>
	    			</div>
	    			<div class="col-12 col-md-6 col-lg-4 p0 amazon-review-box wow fadeIn animated" data-wow-delay="0.6s">
						<div class="media">
							<div class="row">
								<div class="col-sm-4 col-md-5">
									<img class="img-fluid" src="{{ asset('img/product-img/product-img-23.jpg') }} alt="Generic placeholder image">
								</div>
								<div class="col-sm-8 col-md-7 p0 d-flex align-items-center">
									<div class="amazon-review-box-content">
										<div class="rating">
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
											<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
										</div>
										<h6 class="amazon-review-box-title">Mega offer for LG TV Monitor</h6>
										<p class="amazon-review-content">IMPRESSIVE SOUND QUALITY IS THE ULTIOAL &amp; assive noise isolating, NOT active noise cancellation(ANC).</p>
										<div class="price">
											<strong>$90 - $220</strong>
										</div>
										<a href="{{ route('product-details') }}" class="btn btn-primary amazon-details">Details <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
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
        Categories Section
    ============================== -->
    <section id="categories">
    	<div class="container-fluid custom-width">
    		<div class="row">
    			<div class="col-12 col-md-6 col-lg-6 col-xl-4 wow fadeIn animated" data-wow-delay="300ms">
    				<div class="categories-big-box">
    					<div class="categories-title">
    						Most viewed your product video
    					</div>
					    <!-- =========================
					        Youtube Video Section
					    ============================== -->
						<div data-video="cBNBnpmyGM0" id="video">
						  <img class="figure-img img-fluid" src="{{ asset('img/2.jpg') }} alt="Youtube Video">
						</div>
    				</div>
    			</div>
    			<div class="col-12 col-md-6 col-lg-6 col-xl-4">
    				<div class="categories-small-box wow fadeIn animated" data-wow-delay="600ms">
	    				<div class="container">
	    					<div class="row">
	    						<div class="col-md-12">
	    							<div class="d-flex justify-content-start align-items-center">
	    								<div class="categories-info">
	    									<h2 class="categories-name">Smart Phone</h2>
	    									<p class="categories-content">Brilliant visual displays Monitors</p>
											<a href="{{ route('shop') }}" class="btn btn-primary wd-shop-btn">
												Shop now
											</a>
	    								</div>
	    								<div class="categories-img align-items-center">
	    									<img src="{{ asset('img/categories/categories-img-24.jpg') }}" class="img-fluid" alt="categories-img">
	    								</div>
	    							</div>
	    						</div>
	    					</div>
	    				</div>
    				</div>
    				<div class="categories-small-box wow fadeIn animated" data-wow-delay="900ms">
	    				<div class="container">
	    					<div class="row">
	    						<div class="col-md-12">
	    							<div class="d-flex justify-content-start align-items-center">
	    								<div class="categories-img align-items-center">
	    									<img src="{{ asset('img/categories/categories-img-2.jpg') }}" class="img-fluid" alt="categories-img">
	    								</div>
	    								<div class="categories-info">
	    									<h2 class="categories-name">Phone 6610</h2>
	    									<p class="categories-content">Brilliant visual displays Monitors</p>
											<a href="{{ route('shop') }}" class="btn btn-primary wd-shop-btn">
												Shop now
											</a>
	    								</div>
	    							</div>
	    						</div>
	    					</div>
	    				</div>
    				</div>
    			</div>
    			<div class="col-12 col-md-12 col-lg-12 col-xl-4 wow fadeIn animated" data-wow-delay="1200ms">
    				<div class="categories-big-box text-center">
    					<div class="featured-img">
    						<img src="{{ asset('img/categories/categories-img-3.jpg') }}" class="img-fluid" alt="featured-img">
    					</div>
    					<div class="featured-info">
    						<h3 class="featured-product-title">
    							Phone Lumia 730 Dual SIM
    						</h3>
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
    </section>

    <!-- =========================
        Big Message Section
    ============================== -->
    <section id="big-message">
    	<div class="container-fluid custom-width">
    		<div class="row">
    			<div class="col-12 col-md-12 col-lg-4 wow fadeInLeft animated" data-wow-delay="300ms">
    				<div class="message-box">
    					<div class="message-title">
							Be a successful affiliate marketer using
							<strong>Blurb</strong> theme
    					</div>
    					<div class="message-content">
    						Wondering what you should be blogging on? The content marketing report will show you the popular articles on your blog as
    					</div>
    				</div>
    				<div class="message-bar-chart">
    					<img src="{{ asset('img/message-bar-chart.png') }}" class="img-fluid" alt="message-bar-chart">
    				</div>
    			</div>
    			<div class="col-md-1"></div>
    			<div class="col-12 col-md-12 col-lg-7 wow fadeInRight animated" data-wow-delay="300ms">
    				<div class="big-message-img">
    					<img src="{{ asset('img/only-image.png') }}" class="img-fluid" alt="">
    				</div>
    			</div>
    		</div>
    	</div>
    </section>

    <!-- =========================
        Recent-Product Section
    ============================== -->
    <section id="recent-product" class="recent-pro-2">
    	<div class="container-fluid custom-width">
    		<div class="row">
    			<div class="col-md-12 text-center">
    				<h2 class="recent-product-title">Recent Product Comparison</h2>
    			</div>
    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2 wow fadeIn animated" data-wow-delay="100ms">
    				<div class="recent-product-box">
    					<div class="recent-product-img">
    						<a href="{{ route('product-details') }}"><img src="{{ asset('img/product-img/product-img-12.jpg') }}" class="img-fluid" alt="recent-product img"></a>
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
									Phone 550 and  Scorebox  review example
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
    			<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2 wow fadeIn animated" data-wow-delay="200ms">
    				<div class="recent-product-box">
    					<div class="recent-product-img">
    						<a href="{{ route('product-details') }}"><img src="{{ asset('img/product-img/product-img-13.jpg') }}" class="img-fluid" alt="recent-product img"></a>
    						<span class="badge badge-secondary wd-badge green-bg text-uppercase">Hot</span>
    						<div class="recent-product-info">
	    						<div class="d-flex justify-content-between">
	    							<div class="recent-price">
	    								$15.45 - $50.00
	    							</div>
	    							<div class="recente-product-categories">
	    								Camera
	    							</div>
	    						</div>
	    						<div class="recente-product-content">
									Visual camera and  Scorebox  review example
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
    			<div class="col-sm-6 col-12 col-md-4 col-lg-3 col-xl-2 wow fadeIn animated" data-wow-delay="300ms">
    				<div class="recent-product-box">
    					<div class="recent-product-img">
    						<a href="{{ route('product-details') }}"><img src="{{ asset('img/product-img/product-img-15.jpg') }}" class="img-fluid" alt="recent-product img"></a>
    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
    						<div class="recent-product-info">
	    						<div class="d-flex justify-content-between">
	    							<div class="recent-price">
	    								$20.00 - $25.30
	    							</div>
	    							<div class="recente-product-categories">
	    								Camera
	    							</div>
	    						</div>
	    						<div class="recente-product-content">
									Visual Coolpix 6D and  Scorebox  review example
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
    			<div class="col-sm-6 col-12 col-md-4 col-lg-3 col-xl-2 wow fadeIn animated" data-wow-delay="400ms">
    				<div class="recent-product-box">
    					<div class="recent-product-img">
    						<a href="{{ route('product-details') }}"><img src="{{ asset('img/product-img/product-img-16.jpg') }}" class="img-fluid" alt="recent-product img"></a>
    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
    						<div class="recent-product-info">
	    						<div class="d-flex justify-content-between">
	    							<div class="recent-price">
	    								$15.00 - $45.00
	    							</div>
	    							<div class="recente-product-categories">
	    								Camera
	    							</div>
	    						</div>
	    						<div class="recente-product-content">
									Phone 550 and  Scorebox  review example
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
    			<div class="col-sm-6 col-12 col-md-4 col-lg-3 col-xl-2 wow fadeIn animated" data-wow-delay="500ms">
    				<div class="recent-product-box">
    					<div class="recent-product-img">
    						<a href="{{ route('product-details') }}"><img src="{{ asset('img/product-img/product-img-14.jpg') }}" class="img-fluid" alt="recent-product img"></a>
    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
    						<div class="recent-product-info">
	    						<div class="d-flex justify-content-between">
	    							<div class="recent-price">
	    								$52.00 - $72.00
	    							</div>
	    							<div class="recente-product-categories">
	    								Camera
	    							</div>
	    						</div>
	    						<div class="recente-product-content">
									Phone 550 and  Scorebox  review example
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
    			<div class="col-sm-6 col-12 col-md-4 col-lg-3 col-xl-2 wow fadeIn animated" data-wow-delay="600ms">
    				<div class="recent-product-box">
    					<div class="recent-product-img">
    						<a href="{{ route('product-details') }}"><img src="{{ asset('img/product-img/product-img-17.jpg') }}" class="img-fluid" alt="recent-product img"></a>
    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
    						<div class="recent-product-info">
	    						<div class="d-flex justify-content-between">
	    							<div class="recent-price">
	    								$45.00 - $25.00
	    							</div>
	    							<div class="recente-product-categories">
	    								Phones
	    							</div>
	    						</div>
	    						<div class="recente-product-content">
									Phone 550 and  Scorebox  review example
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
    			<div class="col-sm-6 col-12 col-md-4 col-lg-3 col-xl-2 wow fadeIn animated" data-wow-delay="700ms">
    				<div class="recent-product-box">
    					<div class="recent-product-img">
    						<a href="{{ route('product-details') }}"><img src="{{ asset('img/product-img/product-img-15.jpg') }}" class="img-fluid" alt="recent-product img"></a>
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
									Phone 550 and  Scorebox  review example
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
    			<div class="col-sm-6 col-12 col-md-4 col-lg-3 col-xl-2 wow fadeIn animated" data-wow-delay="700ms">
    				<div class="recent-product-box">
    					<div class="recent-product-img">
    						<a href="{{ route('product-details') }}"><img src="{{ asset('img/product-img/product-img-15.jpg') }}" class="img-fluid" alt="recent-product img"></a>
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
									Phone 550 and  Scorebox  review example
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
    			
    			<div class="col-sm-6 col-12 col-md-4 col-lg-3 col-xl-2 wow fadeIn animated" data-wow-delay="900ms">
    				<div class="recent-product-box">
    					<div class="recent-product-img">
    						<a href="{{ route('product-details') }}"><img src="{{ asset('img/product-img/product-img-16.jpg') }}" class="img-fluid" alt="recent-product img"></a>
    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
    						<div class="recent-product-info">
	    						<div class="d-flex justify-content-between">
	    							<div class="recent-price">
	    								$20.00 - $25.30
	    							</div>
	    							<div class="recente-product-categories">
	    								Camera
	    							</div>
	    						</div>
	    						<div class="recente-product-content">
									Visual Coolpix 6D and  Scorebox  review example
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
    			<div class="col-sm-6 col-12 col-md-4 col-lg-3 col-xl-2 wow fadeIn animated" data-wow-delay="1000ms">
    				<div class="recent-product-box">
    					<div class="recent-product-img">
    						<a href="{{ route('product-details') }}"><img src="{{ asset('img/product-img/product-img-12.jpg') }}" class="img-fluid" alt="recent-product img"></a>
    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
    						<div class="recent-product-info">
	    						<div class="d-flex justify-content-between">
	    							<div class="recent-price">
	    								$15.00 - $45.00
	    							</div>
	    							<div class="recente-product-categories">
	    								Camera
	    							</div>
	    						</div>
	    						<div class="recente-product-content">
									Phone 550 and  Scorebox  review example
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
    			<div class="col-sm-6 col-12 col-md-4 col-lg-3 col-xl-2 wow fadeIn animated" data-wow-delay="1200ms">
    				<div class="recent-product-box">
    					<div class="recent-product-img">
    						<a href="{{ route('product-details') }}"><img src="{{ asset('img/product-img/product-img-17.jpg') }}" class="img-fluid" alt="recent-product img"></a>
    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
    						<div class="recent-product-info">
	    						<div class="d-flex justify-content-between">
	    							<div class="recent-price">
	    								$52.00 - $72.00
	    							</div>
	    							<div class="recente-product-categories">
	    								Camera
	    							</div>
	    						</div>
	    						<div class="recente-product-content">
									Phone 550 and  Scorebox  review example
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
    			<div class="col-sm-6 col-12 col-md-4 col-lg-3 col-xl-2 wow fadeIn animated" data-wow-delay="1400ms">
    				<div class="recent-product-box">
    					<div class="recent-product-img">
    						<a href="{{ route('product-details') }}"><img src="{{ asset('img/product-img/product-img-13.jpg') }}" class="img-fluid" alt="recent-product img"></a>
    						<span class="badge badge-secondary wd-badge text-uppercase">New</span>
    						<div class="recent-product-info">
	    						<div class="d-flex justify-content-between">
	    							<div class="recent-price">
	    								$45.00 - $25.00
	    							</div>
	    							<div class="recente-product-categories">
	    								Phones
	    							</div>
	    						</div>
	    						<div class="recente-product-content">
									Phone 550 and  Scorebox  review example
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
    </section>


    <!-- =========================
        Offer time Section
    ============================== -->
	<section id="offer-time">
		<div class="container-fluid custom-width">
			<div class="row">
				<div class="col-12 col-md-12 col-lg-12 col-xl-6 wow fadeInLeft animated" data-wow-delay="300ms">
					<div class="offer-time-box">
						<div class="row">
							<div class="col-sm-5 col-md-6">
								<img src="{{ asset('img/nokia.jpg') }} alt="offer img" class="offer-img">
							</div>
							<div class="col-sm-7 col-md-6 d-flex align-items-center">
								<div class="offer-content">
									<p class="offer-brand-name">Phone 6670</p>
									<h2 class="offer-title">SALE 75% <span>OFF</span></h2>
									<p class="offer-price">At $199 - Only for today</p>
									<div class='countdown' data-date="2018-12-31"></div>
									<div class="offer-btn offer-btn-primary">
										<a href="#" class="btn btn-primary wd-shop-btn">
											Go to <img src="{{ asset('img/offer-ebay-btn.png') }} alt="">
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-12 col-md-12 col-lg-12 col-xl-6 wow fadeInRight animated" data-wow-delay="300ms">
					<div class="offer-time-box">
						<div class="row">
							<div class="col-sm-5 col-md-6">
								<img src="{{ asset('img/iphon.jpg') }} alt="offer img" class="offer-img">
							</div>
							<div class="col-sm-7 col-md-6 d-flex align-items-center">
								<div class="offer-content">
									<p class="offer-brand-name">Visual 8</p>
									<h2 class="offer-title">SALE 75% <span>OFF</span></h2>
									<p class="offer-price">At $199 - Only for today</p>
									<div class='countdown' data-date="2018-12-31"></div>
									<div class="offer-btn offer-btn-green">
										<a href="#" class="btn btn-primary green-btn">
											Go to <img src="{{ asset('img/offer-ebay-btn.png') }} alt="">
										</a>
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
        Blog Section
    ============================== -->
    <section id="wd-news">
    	<div class="container-fluid custom-width">
    		<div class="row">
				<div class="col-md-12 text-center">
					<h2 class="news-title">Weekly Top News</h2>
				</div>
    			<div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-3 wow fadeIn animated" data-wow-delay="300ms">
    				<div class="wd-news-box">
						<figure class="figure">
							<figcaption></figcaption>
							<img src="{{ asset('img/blog/news-img-1.jpg') }}" class="figure-img img-fluid rounded" alt="news-img">
							<div class="wd-news-info">
								<div class="figure-caption"><a href="{{ route('blog-single') }}">ThemeIM provides best affiliate theme and templates like BLURB</a></div>
								<p class="wd-news-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Perspiciatis esse eligendi consectetur dicta minus placeat natus tempora dignissim</p>
								<a href="{{ route('blog-single') }}" class="badge badge-light wd-news-more-btn">Read More <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
							</div>
							<span class="angle-right-to-left"></span>
						</figure>
    				</div>
    			</div>
    			<div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-3 wow fadeIn animated" data-wow-delay="600ms">
    				<div class="wd-news-box">
						<figure class="figure">
							<figcaption></figcaption>
							<img src="{{ asset('img/blog/news-img-2.jpg') }}" class="figure-img img-fluid rounded" alt="news-img">
							<div class="wd-news-info">
								<div class="figure-caption"><a href="{{ route('blog-single') }}">Top 10 affiliate themes and templates you get from ThemeIM</a></div>
								<p class="wd-news-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Perspiciatis esse eligendi consectetur dicta minus placeat natus tempora dignissim</p>
								<a href="{{ route('blog-single') }}" class="badge badge-light wd-news-more-btn">Read More <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
							</div>
							<span class="angle-left-to-right"></span>
						</figure>
    				</div>
    			</div>
    			<div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-3 wow fadeIn animated" data-wow-delay="900ms">
    				<div class="wd-news-box">
						<figure class="figure">
							<figcaption></figcaption>
							<img src="{{ asset('img/blog/news-img-3.jpg') }}" class="figure-img img-fluid rounded" alt="news-img">
							<div class="wd-news-info">
								<div class="figure-caption"><a href="{{ route('blog-single') }}">Make pixel perfect design and development from ThemeIM</a></div>
								<p class="wd-news-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Perspiciatis esse eligendi consectetur dicta minus placeat natus tempora dignissim</p>
								<a href="{{ route('blog-single') }}" class="badge badge-light wd-news-more-btn">Read More <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
							</div>
							<span class="angle-right-to-left"></span>
						</figure>
    				</div>
    			</div>
    			<div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-3 wow fadeIn animated" data-wow-delay="1200ms">
    				<div class="wd-news-box">
						<figure class="figure">
							<figcaption></figcaption>
							<img src="{{ asset('img/blog/news-img-4.jpg') }}" class="figure-img img-fluid rounded" alt="news-img">
							<div class="wd-news-info">
								<div class="figure-caption"><a href="{{ route('blog-single') }}">Best US top catagories affiliate product list from Mobile Hub Theme</a></div>
								<p class="wd-news-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Perspiciatis esse eligendi consectetur dicta minus placeat natus tempora dignissim</p>
								<a href="{{ route('blog-single') }}" class="badge badge-light wd-news-more-btn">Read More <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
							</div>
							<span class="angle-left-to-right"></span>
						</figure>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>

    <!-- =========================
        Call To Action Section
    ============================== -->
    <section id="call-to-action" class=" wow fadeInUp animated" data-wow-delay="0ms">
    	<div class="container-fluid custom-width">
    		<div class="row">
    			<div class="col-12 col-md-12 col-lg-6">
					<h2 class="call-to-action-message">Affiliate with <span class="bold-font">BLURB</span> Theme &#38; Get Maximum
					Sell From Multivendor Store</h2>
    			</div>
    			<div class="col-12 col-md-12 col-lg-6">
    				<div class="d-flex justify-content-center">
	    				<div class="call-to-action-buy-now">
							<a href="https://themeforest.net/item/mobile-hub-affiliate-website-multivendor-store-and-product-review-html5-template/20880845?ref=themeim" class="btn btn-primary wd-shop-btn">
								Purchase Theme
							</a>
						</div>
					</div>
    			</div>
    		</div>
    	</div>
    </section>

    <!-- =========================
       Partner Section
    ============================== -->
    <section id="partner" class="text-center">
    	<div class="container-fluid custom-width">
    		<div class="row">
    			<div class="col-6 col-md-6 col-lg-4 col-xl-2 wow fadeIn animated" data-wow-delay="0ms">
    				<img src="{{ asset('img/partner/partner-img-1.jpg') }}" class="figure-img img-fluid" alt="partner-img">
    			</div>
    			<div class="col-6 col-md-6 col-lg-4 col-xl-2 wow fadeIn animated" data-wow-delay="300ms">
    				<img src="{{ asset('img/partner/partner-img-2.jpg') }}" class="figure-img img-fluid" alt="partner-img">
    			</div>
    			<div class="col-6 col-md-6 col-lg-4 col-xl-2 wow fadeIn animated" data-wow-delay="600ms">
    				<img src="{{ asset('img/partner/partner-img-3.jpg') }}" class="figure-img img-fluid" alt="partner-img">
    			</div>
    			<div class="col-6 col-md-6 col-lg-4 col-xl-2 wow fadeIn animated" data-wow-delay="900ms">
    				<img src="{{ asset('img/partner/partner-img-4.jpg') }}" class="figure-img img-fluid" alt="partner-img">
    			</div>
    			<div class="col-6 col-md-6 col-lg-4 col-xl-2 wow fadeIn animated" data-wow-delay="1200ms">
    				<img src="{{ asset('img/partner/partner-img-5.jpg') }}" class="figure-img img-fluid" alt="partner-img">
    			</div>
    			<div class="col-6 col-md-6 col-lg-4 col-xl-2 wow fadeIn animated" data-wow-delay="1400ms">
    				<img src="{{ asset('img/partner/partner-img-6.jpg') }}" class="figure-img img-fluid" alt="partner-img">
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
    <section class="copyright wow fadeInUp animated copyright-2" data-wow-delay="1500ms">
	    <div class="container">
	    	<div class="row">
	    		<div class="col-md-6">
	    			<div class="copyright-text">
	    				<p class="text-uppercase">COPYRIGHT &copy; 2018</p><a class="created-by" href="http://themeim.com/">ThemeIM</a>
	    			</div>
	    		</div>
	    		<div class="col-md-6">
	    			<div class="brand-logo">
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


