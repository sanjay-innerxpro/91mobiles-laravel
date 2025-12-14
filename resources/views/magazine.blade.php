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
        Header Top Section
    ============================== -->
    

    <!-- =========================
        Main Menu Section
    ============================== -->
    <section id="main-menu" class="sticker-nav style-four double-bg">
    	<div class="container-fluid custom-width">
    		<div class="row">
    			<div class="cus-wd-l p0 angle">
					<div class="menu-container wd-megamenu">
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
							  <li><a href="{{ route('contact') }}">Contact us</a></li>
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
				<div class="cus-wd-r text-right ext-right p0">
					<div class="acc-header-wraper">
                            
                        <div class="account-section">
                            <button class="btn btn-primary" data-toggle="modal" data-target=".bd-example-modal-lg2">
                                <i class="fa fa-sign-in" aria-hidden="true"></i><span>Login/Register</span> 
                            </button>

                            <div class="modal fade bd-example-modal-lg2" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="container">
                                            <div class="row text-left">
                                                <div class="col-md-12 p0">

                                                    <div class="modal-tab-section wd-modal-tabs">
                                                        <ul class="nav nav-tabs wd-modal-tab-menu text-center" id="myTab" role="tablist">
                                                            <li class="nav-item">
                                                                <a class="nav-link active" id="login-tab" data-toggle="tab" href="#login" role="tab" aria-controls="login" aria-expanded="true">Login</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" id="sign-up-tab" data-toggle="tab" href="#sign-up" role="tab" aria-controls="sign-up">Sign up</a>
                                                            </li>
                                                        </ul>
                                                        <div class="tab-content" id="myTabContent">
                                                            <div class="tab-pane fade show active" id="login" role="tabpanel" aria-labelledby="login-tab">

                                                            <div class="row">
                                                                <div class="col-md-6 p0 brand-description-area">
                                                                    <img src="{{ asset('img/login-img-1.jpg') }}" class="img-fluid" alt="">
                                                                    <div class="brand-description">
                                                                        <div class="brand-logo">
                                                                            <img src="{{ asset('img/logo.png') }} alt="Logo">
                                                                        </div>
                                                                        <div class="modal-description">
                                                                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod teoccaecvoluptatem.</p>
                                                                        </div>
                                                                        <ul class="list-unstyled">
                                                                            <li class="media">
                                                                                <i class="fa fa-check" aria-hidden="true"></i>
                                                                                <div class="media-body">
                                                                                    Lorem ipsum dolor sit amet, consecadipisicing 
                                                                                    elit, sed do eiusmod teoccaecvoluptatem.
                                                                                </div>
                                                                            </li>
                                                                            <li class="media my-4">
                                                                                <i class="fa fa-check" aria-hidden="true"></i>
                                                                                <div class="media-body">
                                                                                    Lorem ipsum dolor sit amet, consecadipisicing 
                                                                                    elit, sed do eiusmod teoccaecvoluptatem.
                                                                                </div>
                                                                            </li>
                                                                            <li class="media">
                                                                                <i class="fa fa-check" aria-hidden="true"></i>
                                                                                <div class="media-body">
                                                                                    Lorem ipsum dolor sit amet, consecadipisicing 
                                                                                    elit, sed do eiusmod teoccaecvoluptatem.
                                                                                </div>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12 col-lg-6 p0">
                                                                    <div class="login-section text-center">
                                                                        <div class="social-media">
                                                                            <a href="#" class="facebook-bg"><i class="fa fa-facebook" aria-hidden="true"></i> Login</a>
                                                                            <a href="#" class="twitter-bg"><i class="fa fa-twitter" aria-hidden="true"></i> Login</a>
                                                                            <a href="#" class="google-bg"><i class="fa fa-google-plus" aria-hidden="true"></i> Login</a>
                                                                        </div>
                                                                        <div class="login-form text-left">
                                                                            <form>
                                                                                <div class="form-group">
                                                                                    <label for="exampleInputEmail-login">User name</label>
                                                                                    <input class="form-control" id="exampleInputEmail-login" placeholder="John mist |" type="text">
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label for="exampleInputPassword-login-pass-2">Password</label>
                                                                                    <input class="form-control" id="exampleInputPassword-login-pass-2" placeholder="*** *** ***" type="password">
                                                                                </div>
                                                                                <button type="submit" class="btn btn-primary wd-login-btn">LOGIN</button>

                                                                                <div class="form-check">
                                                                                    <label class="form-check-label">
                                                                                        <input class="form-check-input" type="checkbox">
                                                                                        Save this password
                                                                                    </label>
                                                                                </div>

                                                                                <div class="wd-policy">
                                                                                    <p>
                                                                                        By Continuing. I conferm that i have read and userstand the <a href="#">terms of uses</a> and <a href="#">Privacy Policy</a>. 
                                                                                        Don’t have an account? <a href="#" class="black-color"><strong><u>Sign up</u></strong></a>
                                                                                    </p>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            </div>
                                                            <div class="tab-pane fade" id="sign-up" role="tabpanel" aria-labelledby="sign-up-tab">

                                                            <div class="row">
                                                                <div class="col-md-6 p0 brand-login-section">
                                                                    <img src="{{ asset('img/login-img-2.jpg') }}" class="img-fluid" alt="">
                                                                    <div class="brand-description">
                                                                        <div class="brand-logo">
                                                                            <img src="{{ asset('img/logo.png') }} alt="Logo">
                                                                        </div>
                                                                        <div class="modal-description">
                                                                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod teoccaecvoluptatem.</p>
                                                                        </div>
                                                                        <ul class="list-unstyled">
                                                                            <li class="media">
                                                                                <i class="fa fa-check" aria-hidden="true"></i>
                                                                                <div class="media-body">
                                                                                    Lorem ipsum dolor sit amet, consecadipisicing 
                                                                                    elit, sed do eiusmod teoccaecvoluptatem.
                                                                                </div>
                                                                            </li>
                                                                            <li class="media my-4">
                                                                                <i class="fa fa-check" aria-hidden="true"></i>
                                                                                <div class="media-body">
                                                                                    Lorem ipsum dolor sit amet, consecadipisicing 
                                                                                    elit, sed do eiusmod teoccaecvoluptatem.
                                                                                </div>
                                                                            </li>
                                                                            <li class="media">
                                                                                <i class="fa fa-check" aria-hidden="true"></i>
                                                                                <div class="media-body">
                                                                                    Lorem ipsum dolor sit amet, consecadipisicing 
                                                                                    elit, sed do eiusmod teoccaecvoluptatem.
                                                                                </div>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6 p0">
                                                                    <div class="sign-up-section text-center">
                                                                        <div class="login-form text-left">
                                                                            <form>
                                                                                <div class="form-group">
                                                                                    <label for="exampleInputname1">First name</label>
                                                                                    <input class="form-control" id="exampleInputname1" placeholder="First Name" type="text">
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label for="exampleInputname2">Last name</label>
                                                                                    <input class="form-control" id="exampleInputname2" placeholder="Last Name" type="text">
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label for="exampleInputEmail-sign-up">Email</label>
                                                                                    <input class="form-control" id="exampleInputEmail-sign-up" placeholder="Enter you email ..." type="text">
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label for="exampleInputPassword-login-pass">Password</label>
                                                                                    <input class="form-control" id="exampleInputPassword-login-pass" placeholder="*** *** ***" type="password">
                                                                                </div>
                                                                                <button type="submit" class="btn btn-primary wd-login-btn">Sign Up</button>

                                                                                <div class="wd-policy">
                                                                                    <p>
                                                                                        By Continuing. I conferm that i have read and userstand the <a href="#">terms of uses</a> and <a href="#">Privacy Policy</a>. 
                                                                                        Don’t have an account? <a href="#" class="black-color"><strong><u>Sign up</u></strong></a>
                                                                                    </p>
                                                                                </div>
                                                                            </form>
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
                                </div>
                            </div>
                        </div>
				        <div class="serch-wrapper">
                            <div class="search">
                                <input class="search-input" placeholder="Search" type="text">
                                <a href="javascript:void(0)"><i class="fa fa-search"></i></a>
                            </div>
                        </div>
						<!-- ========================= Cart Out ============================== -->
						
							<div class="header-cart style-four">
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

				<!-- =========================
					 Cart Out 
				============================== -->
				<div class="col-4 col-md-2 col-lg-1 text-right p0 d-md-none display-none-xl">
					<div class="header-cart">
						<a class="header-wishlist" href="#">
							<i class="fa fa-heart-o" aria-hidden="true"></i>
						</a>
						<div class="dropdown wd-compare-btn">
						  <button class="btn btn-secondary dropdown-toggle compare-btn" type="button" id="dropdownMenu-cart" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						    <img src="{{ asset('img/cart.png') }} alt="cart">
						  </button>
						  <span class="count">5</span>
						  <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenu-cart">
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
								<a href="{{ route('compare-products') }}" class="btn btn-primary go-compare-page">Compare <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
							</div>
						  </div>
						</div>
					</div>
				</div>
            </div>
    	</div>
    </section>

    <!-- =========================
        Magazine top Section
    ============================== -->
    
    <section class="magazine-top">
        <div class="container-fluid custom-width">
           <div class="row">
               <div class="col-lg-2 col-xl-2 d-md-none d-xl-block">
                  <div class="mag-left-banner">
                      <img src="{{ asset('img/product-img/mag-left-banner.png') }} alt="">
                      <a href="{{ route('shop') }}" class="btn btn-primary wd-shop-btn">Shop Now</a>
                  </div>
               </div>
                <div class="col-lg-12 col-xl-10 ">
                    <!--Holiday deals area start-->
                    <div class="holiday-deals">
                        <div class=" row d-flex  align-items-center">
                            <div class="order-2 order-sm-1 col-lg-12 col-xl-2">
                                <h6>Your Holiday Deals</h6>
                            </div>
                            <div class="order-3 order-sm-2 col-12 col-sm-8 col-md-9 col-lg-9 col-xl-7">
                               <!--Single holiday car-->
                                <div class="holiday-carousel owl-carousel owl-theme">
                                   
                                    <div class="sin-hol-car item">
                                       <a href="#">
                                          <div class="hc-l">
                                            <p>SK hynix SL308</p>
                                            <p>2.5" 500GB</p>
                                            <p><span>$18</span> - $45</p>
                                        </div>
                                        <div class="hc-r">
                                            <img src="{{ asset('img/product-img/deal-pro1.png') }} alt="">
                                        </div>
                                           
                                       </a>
                                    </div>
                                    
                                    <div class="sin-hol-car item">
                                       <a href="">
                                          <div class="hc-l">
                                            <p>SK hynix SL308</p>
                                            <p>2.5" 500GB</p>
                                            <p><span>$18</span> - $45</p>
                                        </div>
                                        <div class="hc-r">
                                            <img src="{{ asset('img/product-img/deal-pro2.png') }} alt="">
                                        </div>
                                           
                                       </a>
                                    </div>
                                    
                                    <div class="sin-hol-car item">
                                       <a href="#">
                                          <div class="hc-l">
                                            <p>SK hynix SL308</p>
                                            <p>2.5" 500GB</p>
                                            <p><span>$18</span> - $45</p>
                                        </div>
                                        <div class="hc-r">
                                            <img src="{{ asset('img/product-img/deal-pro3.png') }} alt="">
                                        </div>
                                           
                                       </a>
                                    </div>
                                    
                                    <div class="sin-hol-car item">
                                       <a href="#">
                                           <div class="hc-l">
                                            <p>SK hynix SL308</p>
                                            <p>2.5" 500GB</p>
                                            <p><span>$18</span> - $45</p>
                                        </div>
                                        <div class="hc-r">
                                            <img src="{{ asset('img/product-img/deal-pro4.png') }} alt="">
                                        </div>
                                       </a>
                                    </div>
                                    
                                </div>
                                
                            </div>
                            <div class="order-1 order-sm-3 col-12 col-sm-4 col-md-3 col-lg-3 col-xl-3 ">
                                <div class="notice-board">
                                   <a href=""><img src="{{ asset('img/icon/notice.png') }} alt=""></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Holiday deals area end-->
                    <!--Magazine Big offer start-->
                    <div class="big-offer ">
                        <div class="sin-big-offer n1">
                            <img src="{{ asset('img/product-img/big-deal1.png') }} alt="">
                            <a href="{{ route('shop') }}" class="btn btn-primary wd-shop-btn pos-1">Shop Now</a>
                        </div>
                        
                        <div class="sin-big-offer mar-left n2">
                            <img src="{{ asset('img/product-img/big-deal2.png') }} alt="">
                            <a href="{{ route('shop') }}" class="btn btn-primary wd-shop-btn pos-2">Shop Now</a>
                            <div class="count-down">
                                <div data-countdown="2018/12/11"></div>
                            </div>
                        </div>
                        
                        <div class="sin-big-offer n3">
                            <img src="{{ asset('img/product-img/big-deal3.png') }} alt="">
                            <a href="{{ route('shop') }}" class="btn btn-primary wd-shop-btn pos-3">Shop Now</a>
                        </div>
                    </div>
                    <!--Magazine Big offer end-->
                    
                    <div class="mag-details">
                        <div class="wd-service">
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
                    </div>
                </div>
           </div>
        </div>
    </section>
    
    <!-- =========================
        Magazine fullwidt carousel Section
    ============================== -->
    
    
    <section class="full-carousel">
        <div class="fullwidth-carousel owl-carousel owl-theme">
           
            <div class="sin-fw-carousel item">
                <img src="{{ asset('img/blog-img/mag-fw1.jpg') }} alt="">
                <div class="full-width-con">
                    <div class="top-content">
                        <h6>Best Match</h6>
                        <div class="rating">
                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="bot-cont">
                        <h2>$99</h2>
                        <a href="#">Smartphone - J2 (2016) - 5" - 1.5GB RAM 
8GB ROM - 8MP Camera - Gold</a>
                    </div>
                    <div class="bottom-line">
                        <h2><a href="">Deals Based on Review</a></h2>
                    </div>
                </div>
            </div>
                   
            <div class="sin-fw-carousel item">
                <img src="{{ asset('img/blog-img/mag-fw2.jpg') }} alt="">
                <div class="full-width-con">
                    <div class="top-content">
                        <h6>Hot Deals</h6>
                        <div class="rating">
                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="bot-cont">
                        <h2>$110</h2>
                        <a href="#">Smartphone - J2 (2016) - 5" - 1.5GB RAM 
8GB ROM - 8MP Camera - Gold</a>
                    </div>
                    <div class="bottom-line">
                        <h2><a href="">Compare</a></h2>
                    </div>
                </div>
            </div>
                   
            <div class="sin-fw-carousel item">
                <img src="{{ asset('img/blog-img/mag-fw3.jpg') }} alt="">
                <div class="full-width-con">
                    <div class="top-content">
                        <h6>Unlock</h6>
                        <div class="rating">
                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="bot-cont">
                        <h2>$50</h2>
                        <a href="#">Smartphone - J2 (2016) - 5" - 1.5GB RAM 
8GB ROM - 8MP Camera - Gold</a>
                    </div>
                    <div class="bottom-line">
                        <h2><a href="">Deals Based on Review</a></h2>
                    </div>
                </div>
            </div>
                   
            <div class="sin-fw-carousel item">
                <img src="{{ asset('img/blog-img/mag-fw4.jpg') }} alt="">
                <div class="full-width-con">
                    <div class="top-content">
                        <h6>Black Friday</h6>
                        <div class="rating">
                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="bot-cont">
                        <h2>$450</h2>
                        <a href="#">Smartphone - J2 (2016) - 5" - 1.5GB RAM 
8GB ROM - 8MP Camera - Gold</a>
                    </div>
                    <div class="bottom-line">
                        <h2><a href="">Deals Based on Review</a></h2>
                    </div>
                </div>
            </div>
                   
            <div class="sin-fw-carousel item">
                <img src="{{ asset('img/blog-img/mag-fw5.jpg') }} alt="">
                <div class="full-width-con">
                    <div class="top-content">
                        <h6>Best Match</h6>
                        <div class="rating">
                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="bot-cont">
                        <h2>$300</h2>
                        <a href="#">Smartphone - J2 (2016) - 5" - 1.5GB RAM 
8GB ROM - 8MP Camera - Gold</a>
                    </div>
                    <div class="bottom-line">
                        <h2><a href="">Compare</a></h2>
                    </div>
                </div>
            </div>
                    
        </div>
    </section>
      <!-- =========================
        Magazine tab  Section
    ============================== -->
    <section class="tab-magazine recent-pro-2">
        <div class="container-fluid custom-width">
            <div class="row">
               <div class="col-lg-8 col-xl-6">
                   <div class="tab-maga-wrapper">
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
                  <div class="tab-content" id="myTabContent-recent">
						<div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <div class="magazine-sin">
                                <img src="{{ asset('img/blog-img/mag-tab1.jpg') }} alt="">
                                <div class="magazine-tab-con">
                                    <h2>Featured deals in <br>Mobiles &<span>Accessories</span></h2>
                                    <p><span>$1189</span> - $356</p>
                                    <div class="tab-bottom">
                                        <h3><a href="#">OnePlus 5T (Midnight Black 6GB RAM + 64GB memory)</a></h3>
                                        <div class="tab-rating">
                                            <p>4.5</p>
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
						<div class="tab-pane fade" id="ebay" role="tabpanel" aria-labelledby="ebay-tab">
                            <div class="magazine-sin">
                                <img src="{{ asset('img/blog-img/mag-tab1.jpg') }} alt="">
                                <div class="magazine-tab-con">
                                    <h2>Featured deals in <br>Mobiles &<span>Accessories</span></h2>
                                    <p><span>$1189</span> - $356</p>
                                    <div class="tab-bottom">
                                        <h3><a href="#">OnePlus 5T (Midnight Black 6GB RAM + 64GB memory)</a></h3>
                                        <div class="tab-rating">
                                            <p>4.5</p>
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
						<div class="tab-pane fade" id="Elipkart" role="tabpanel" aria-labelledby="Elipkart-tab">
							<div class="magazine-sin">
                                <img src="{{ asset('img/blog-img/mag-tab1.jpg') }} alt="">
                                <div class="magazine-tab-con">
                                    <h2>Featured deals in <br>Mobiles &<span>Accessories</span></h2>
                                    <p><span>$1189</span> - $356</p>
                                    <div class="tab-bottom">
                                        <h3><a href="#">OnePlus 5T (Midnight Black 6GB RAM + 64GB memory)</a></h3>
                                        <div class="tab-rating">
                                            <p>4.5</p>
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
						<div class="tab-pane fade" id="aliexpress" role="tabpanel" aria-labelledby="aliexpress-tab">
							<div class="magazine-sin">
                                <img src="{{ asset('img/blog-img/mag-tab1.jpg') }} alt="">
                                <div class="magazine-tab-con">
                                    <h2>Featured deals in <br>Mobiles &<span>Accessories</span></h2>
                                    <p><span>$1189</span> - $356</p>
                                    <div class="tab-bottom">
                                        <h3><a href="#">OnePlus 5T (Midnight Black 6GB RAM + 64GB memory)</a></h3>
                                        <div class="tab-rating">
                                            <p>4.5</p>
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
						<div class="tab-pane fade" id="alibaba" role="tabpanel" aria-labelledby="alibaba-tab">
							<div class="magazine-sin">
                                <img src="{{ asset('img/blog-img/mag-tab1.jpg') }} alt="">
                                <div class="magazine-tab-con">
                                    <h2>Featured deals in <br>Mobiles &<span>Accessories</span></h2>
                                    <p><span>$1189</span> - $356</p>
                                    <div class="tab-bottom">
                                        <h3><a href="#">OnePlus 5T (Midnight Black 6GB RAM + 64GB memory)</a></h3>
                                        <div class="tab-rating">
                                            <p>4.5</p>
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
               <div class="col-lg-4 col-xl-6">
                   <div class="row">
                       <div class="col-xl-8">
                           <div class="c-area-wrapper">
                                <div class="sin-tab-pro">
                                    <div class="st-img">
                                        <img src="{{ asset('img/product-img/mag-tabs1.jpg') }} alt="">
                                    </div>
                                    <div class="tp-content">
                                        <a href="#">HTC Desire 530 and Scorebox example</a>
                                        <div class="rating">
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                        </div>
                                        <p>October 28, 2016 2 comments</p>
                                    </div>
                                </div>
                                
                                <div class="sin-tab-pro">
                                    <div class="st-img">
                                        <img src="{{ asset('img/product-img/mag-tabs2.jpg') }} alt="">
                                    </div>
                                    <div class="tp-content">
                                        <a href="#">LG K7 and combined Content Egg</a>
                                        <div class="rating">
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                        </div>
                                        <p>October 28, 2016 2 comments</p>
                                    </div>
                                </div>
                                
                                <div class="sin-tab-pro">
                                    <div class="st-img">
                                        <img src="{{ asset('img/product-img/mag-tabs3.jpg') }} alt="">
                                    </div>
                                    <div class="tp-content">
                                        <a href="#">Samsung galaxy S7 and how to divide </a>
                                        <div class="rating">
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                        </div>
                                        <p>October 28, 2016 2 comments</p>
                                    </div>
                                </div>
                           </div>
                       </div>
                       <div class="col-xl-4 d-md-none d-xl-block">
                           <div class="mag-add">
                              <a href="#"><img src="{{ asset('img/product-img/mag-add.jpg') }} alt=""></a>
                           </div>
                       </div>
                   </div>
               </div>
                
            </div>
        </div>
    </section>
    
      <!-- =========================
        Magazine blog Section
    ============================== -->
    
    <section class="maz-blog">
        <div class="container-fluid custom-width">
            <div class="row">
                <div class="col-sm-6 col-md-4 col-xl-3">
                    <div class="mag-sin-blog">
                       <div class="mag-sinb-img">
                           <img src="{{ asset('img/product-img/mag-rev2.jpg') }} alt="">
                        <div class="mag-blog-tag">
                            <a href="#">Shop</a>
                            <a href="#">e-commerce</a>
                            <a href="#">Affiliate</a>
                        </div>
                       </div>
                        
                        <div class="mag-blog-content">
                           <p>supervendor  October 28 . 2016</p>
                           <h2><a href="#">Photo 550 and Scorebox review example</a></h2>
                           <p class="mag-blog-con">
                               This is example of scorebox shortcode in widget. You can find parameters here It has introduced a new storage option though, with a 32GB model now ...
                           </p>
                            <a class="readmore" href="#">Read More</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-sm-6 col-md-4 col-xl-3">
                    <div class="mag-sin-blog">
                       <div class="mag-sinb-img">
                           <img src="{{ asset('img/product-img/mag-rev1.jpg') }} alt="">
                        <div class="mag-blog-tag">
                            <a href="#">Shop</a>
                            <a href="#">e-commerce</a>
                            <a href="#">Affiliate</a>
                        </div>
                       </div>
                        
                        <div class="mag-blog-content">
                           <p>supervendor  October 28 . 2016</p>
                           <h2><a href="#">Photo 550 and Scorebox review example</a></h2>
                           <p class="mag-blog-con">
                               This is example of scorebox shortcode in widget. You can find parameters here It has introduced a new storage option though, with a 32GB model now ...
                           </p>
                            <a class="readmore" href="#">Read More</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-sm-6 col-md-4 col-xl-3">
                    <div class="mag-sin-blog">
                       <div class="mag-sinb-img">
                           <img src="{{ asset('img/product-img/mag-rev3.jpg') }} alt="">
                        <div class="mag-blog-tag">
                            <a href="#">Shop</a>
                            <a href="#">e-commerce</a>
                            <a href="#">Affiliate</a>
                        </div>
                       </div>
                        
                        <div class="mag-blog-content">
                           <p>supervendor  October 28 . 2016</p>
                           <h2><a href="#">Photo 550 and Scorebox review example</a></h2>
                           <p class="mag-blog-con">
                               This is example of scorebox shortcode in widget. You can find parameters here It has introduced a new storage option though, with a 32GB model now ...
                           </p>
                            <a class="readmore" href="#">Read More</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-sm-6 col-md-12 col-xl-3">
                   <div class="blog-right-sin">
                       <img src="{{ asset('img/product-img/mag-rev4.jpg') }} alt="">
                       <div class="blog-right-sin-con">
                           <a href="#">HTC Desire 530 and Scorebox example</a>
                           <p>supervendor  October 28 . 2016</p>
                       </div>
                   </div>
                   
                   <div class="blog-right-sin">
                       <img src="{{ asset('img/product-img/mag-rev5.jpg') }} alt="">
                       <div class="blog-right-sin-con">
                           <a href="#">HTC Desire 530 and Scorebox example</a>
                           <p>supervendor  October 28 . 2016</p>
                       </div>
                   </div>
                    
                </div>
            </div>
        </div>
    </section>
    
    <!-- =========================
        Product and Banner  Section
    ============================== -->
    
    <section class="Pro-and-banner">
        <div class="container-fluid custom-width">
            <div class="row">
               <div class="col-xl-12">
                   <h1>Trending Now</h1>
               </div>
            </div>
            <div class="row ">
                <div class="col-sm-6 col-md-3 col-xl-3">
                    <div class="sin-pro-ban">
                        <img src="{{ asset('img/product-img/mag-tabimg1.jpg') }} alt="">
                        <div class="pro-ban-con">
                            <a href="#">Alienware AW2518H 240Hz G-Sync Monitor Review</a>
                            <p>Supervendor  October 28 . 2016</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3 col-xl-3">
                    <div class="sin-pro-ban">
                        <img src="{{ asset('img/product-img/mag-tabimg2.jpg') }} alt="">
                        <div class="pro-ban-con">
                            <a href="#">Star Wars Battlefront II Performance Review</a>
                            <p>Supervendor  October 28 . 2016</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3 col-xl-3">
                    <div class="sin-pro-ban">
                        <img src="{{ asset('img/product-img/mag-tabimg3.jpg') }} alt="">
                        <div class="pro-ban-con">
                            <a href="#">Antec P110 Luce Case Review Is it necessary</a>
                            <p>Supervendor  October 28 . 2016</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3 col-xl-3">
                   <div class="mag-add">
                       <a href="#"><img src="{{ asset('img/product-img/mag-add2.jpg') }} alt=""></a>
                   </div>
                    
                </div>
            </div>
        </div>
    </section>
    
    <!-- =========================
        Product and Banner  Section two
    ============================== -->
    
    <section class="Pro-and-banner mar-top-minus">
        <div class="container-fluid custom-width">
            <div class="row">
                <div class="col-md-3 col-xl-3 d-sm-none d-md-block">
                   <div class="mag-add">
                       <a href="#"><img src="{{ asset('img/product-img/mag-add3.jpg') }} alt=""></a>
                   </div>
                    
                </div>
                <div class="col-md-9">
                    <h1>Best Review of the week</h1>
                    <div class="row justify-content-center">
                        <div class="col-sm-6 col-md-4 col-xl-4">
                            <div class="sin-pro-ban">
                                <img src="{{ asset('img/product-img/mag-tabimg4.jpg') }} alt="">
                                <div class="pro-ban-con">
                                    <a href="#">Alienware AW2518H 240Hz G-Sync Monitor Review</a>
                                    <p>Supervendor October 28 . 2016</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4 col-xl-4">
                            <div class="sin-pro-ban">
                                <img src="{{ asset('img/product-img/mag-tabimg5.jpg') }} alt="">
                                <div class="pro-ban-con">
                                    <a href="#">Star Wars Battlefront II Performance Review</a>
                                    <p>Supervendor October 28 . 2016</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4 col-xl-4">
                            <div class="sin-pro-ban">
                                <img src="{{ asset('img/product-img/mag-tabimg6.jpg') }} alt="">
                                <div class="pro-ban-con">
                                    <a href="#">Antec P110 Luce Case Review Is it necessary</a>
                                    <p>Supervendor October 28 . 2016</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- =========================
        Product and Banner  Section three
    ============================== -->
    
    <section class="Pro-and-banner pad-top-30">
        <div class="container-fluid custom-width">
            <div class="row">
                <div class="col-md-9">
                    <h1>Best Store of the week</h1>
                    <div class="row justify-content-center">
                        <div class="col-sm-6 col-md-4 col-xl-4">
                            <div class="sin-pro-ban">
                                <img src="{{ asset('img/product-img/mag-tabimg7.jpg') }} alt="">
                                <div class="pro-ban-con">
                                    <a href="#">Alienware AW2518H 240Hz G-Sync Monitor Review</a>
                                    <p>Supervendor October 28 . 2016</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4 col-xl-4">
                            <div class="sin-pro-ban">
                                <img src="{{ asset('img/product-img/mag-tabimg8.jpg') }} alt="">
                                <div class="pro-ban-con">
                                    <a href="#">Star Wars Battlefront II Performance Review</a>
                                    <p>Supervendor October 28 . 2016</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4 col-xl-4">
                            <div class="sin-pro-ban">
                                <img src="{{ asset('img/product-img/mag-tabimg9.jpg') }} alt="">
                                <div class="pro-ban-con">
                                    <a href="#">Antec P110 Luce Case Review Is it necessary</a>
                                    <p>Supervendor October 28 . 2016</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-md-3">
                   <div class="mag-add">
                       <a href="#"><img src="{{ asset('img/product-img/mag-add4.jpg') }} alt=""></a>
                   </div>
                    
                </div>
            </div>
        </div>
    </section>
    
    <!-- =========================
        Magazine review section
    ============================== -->
    
    <section class="mag-review">
        <div class="container-fluid custom-width">
            <div class="row">
                <div class="col-xl-12">
                    <h1>Best Review Product</h1>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6 col-md-6 col-xl-3">
                    <div class="sin-mag-rev">
                        <div class="mr-img">
                            <img src="{{ asset('img/product-img/product-img-17.jpg') }} alt="">
                        </div>
                        <div class="mag-rev-con">
                            <div class="mr-meta">
                                <a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>226 Comments</a>
                                <a href="#"><i class="fa fa-eye" aria-hidden="true"></i>226,658</a>
                            </div>
                            <h3><a href="#">Alienware AW2518H 240Hz G-Sync Monitor Review</a></h3>
                            <div class="inner-rev">
                                <span>Market 1</span>
                                <div class="rating">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="inner-rev">
                                <span>Market 2</span>
                                <div class="rating">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="inner-rev">
                                <span>Market 3</span>
                                <div class="rating">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                </div>
                            </div>
                           
                            <div class="progress blue">
                                <span class="progress-left">
                                    <span class="progress-bar"></span>
                                </span>
                                <span class="progress-right">
                                    <span class="progress-bar"></span>
                                </span>
                                <div class="progress-value">4.5</div>
                            </div>
                            <div class="rating pro-bar">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                            </div>
                            <div class="rev-readmore">
                                <a href="#" class="pr-btn">read more</a>
                            </div>
                            
                        </div>
                    </div>
                </div>
                
                <div class="col-sm-6 col-md-6 col-xl-3">
                    <div class="sin-mag-rev">
                        <div class="mr-img">
                            <img src="{{ asset('img/product-img/product-img-12.jpg') }} alt="">
                        </div>
                        <div class="mag-rev-con">
                            <div class="mr-meta">
                                <a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>226 Comments</a>
                                <a href="#"><i class="fa fa-eye" aria-hidden="true"></i>
                        226,658</a>
                            </div>
                            <h3><a href="#">Alienware AW2518H 240Hz G-Sync Monitor Review</a></h3>
                            <div class="inner-rev">
                                <span>Market 1</span>
                                <div class="rating">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="inner-rev">
                                <span>Market 2</span>
                                <div class="rating">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="inner-rev">
                                <span>Market 3</span>
                                <div class="rating">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                </div>
                            </div>
                           
                            <div class="progress blue">
                                <span class="progress-left">
                                    <span class="progress-bar"></span>
                                </span>
                                <span class="progress-right">
                                    <span class="progress-bar"></span>
                                </span>
                                <div class="progress-value">4.5</div>
                            </div>
                            <div class="rating pro-bar">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                            </div>
                            <div class="rev-readmore">
                                <a href="#" class="pr-btn">read more</a>
                            </div>
                            
                        </div>
                    </div>
                </div>
                
                <div class="col-sm-6 col-md-6 col-xl-3">
                    <div class="sin-mag-rev">
                        <div class="mr-img">
                            <img src="{{ asset('img/product-img/product-img-16.jpg') }} alt="">
                        </div>
                        <div class="mag-rev-con">
                            <div class="mr-meta">
                                <a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>226 Comments</a>
                                <a href="#"><i class="fa fa-eye" aria-hidden="true"></i>226,658</a>
                            </div>
                            <h3><a href="#">Alienware AW2518H 240Hz G-Sync Monitor Review</a></h3>
                            <div class="inner-rev">
                                <span>Market 1</span>
                                <div class="rating">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="inner-rev">
                                <span>Market 2</span>
                                <div class="rating">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="inner-rev">
                                <span>Market 3</span>
                                <div class="rating">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                </div>
                            </div>
                           
                            <div class="progress blue">
                                <span class="progress-left">
                                    <span class="progress-bar"></span>
                                </span>
                                <span class="progress-right">
                                    <span class="progress-bar"></span>
                                </span>
                                <div class="progress-value">4.5</div>
                            </div>
                            <div class="rating pro-bar">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                            </div>
                            <div class="rev-readmore">
                                <a href="#" class="pr-btn">read more</a>
                            </div>
                            
                        </div>
                    </div>
                </div>
                
                <div class="col-sm-6 col-md-6 col-xl-3">
                    <div class="sin-mag-rev">
                        <div class="mr-img">
                            <img src="{{ asset('img/product-img/product-img-15.jpg') }} alt="">
                        </div>
                        <div class="mag-rev-con">
                            <div class="mr-meta">
                                <a href="#"><i class="fa fa-comments-o" aria-hidden="true"></i>226 Comments</a>
                                <a href="#"><i class="fa fa-eye" aria-hidden="true"></i>226,658</a>
                            </div>
                            <h3><a href="#">Alienware AW2518H 240Hz G-Sync Monitor Review</a></h3>
                            <div class="inner-rev">
                                <span>Market 1</span>
                                <div class="rating">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="inner-rev">
                                <span>Market 2</span>
                                <div class="rating">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="inner-rev">
                                <span>Market 3</span>
                                <div class="rating">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                </div>
                            </div>
                           
                            <div class="progress blue">
                                <span class="progress-left">
                                    <span class="progress-bar"></span>
                                </span>
                                <span class="progress-right">
                                    <span class="progress-bar"></span>
                                </span>
                                <div class="progress-value">4.5</div>
                            </div>
                            <div class="rating pro-bar">
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                    <a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                            </div>
                            <div class="rev-readmore">
                                <a href="#" class="pr-btn">read more</a>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    
    <!-- =========================
        Product Carousel  Section
    ============================== -->
    
    <section class="pro-carousel">
        <div class="pro-carousel-start owl-carousel owl-theme">
           <!--single carousel-->
            <div class="item sin-pc">
                <img src="{{ asset('img/product-img/ps1.jpg') }} alt="">
                <a href="#">8 Things You Should Never Do in Paris</a>
            </div>
            <!--single carousel-->
            <div class="item sin-pc">
                <img src="{{ asset('img/product-img/ps2.jpg') }} alt="">
                <a href="#">End Your Nightly Snoring Nightmare</a>
            </div>
            <!--single carousel-->
            <div class="item sin-pc">
                <img src="{{ asset('img/product-img/ps3.jpg') }} alt="">
                <a href="#">21 Extremely Funny Thoughts To Celebrate</a>
            </div>
            <!--single carousel-->
            <div class="item sin-pc">
                <img src="{{ asset('img/product-img/ps4.jpg') }} alt="">
                <a href="#">Hilary Duff Shows Off Her Flat Stomach</a>
            </div>
            <!--single carousel-->
            <div class="item sin-pc">
                <img src="{{ asset('img/product-img/ps5.jpg') }} alt="">
                <a href="#">Hilary Duff Shows Off Her Flat Stomach</a>
            </div>
            <!--single carousel-->
            <div class="item sin-pc">
                <img src="{{ asset('img/product-img/ps6.jpg') }} alt="">
                <a href="#">8 Things You Should Never Do in Paris</a>
            </div>
            <!--single carousel-->
            <div class="item sin-pc">
                <img src="{{ asset('img/product-img/ps7.jpg') }} alt="">
                <a href="#">Watch Out. This Girl Knows to Sell Videos</a>
            </div>
            <!--single carousel-->
            <div class="item sin-pc">
                <img src="{{ asset('img/product-img/ps8.jpg') }} alt="">
                <a href="#">Hilary Duff Shows Off Her Flat Stomach</a>
            </div>
            <!--single carousel-->
            <div class="item sin-pc">
                <img src="{{ asset('img/product-img/ps9.jpg') }} alt="">
                <a href="#">Hilary Duff Shows Off Her Flat Stomach</a>
            </div>
            <!--single carousel-->
            <div class="item sin-pc">
                <img src="{{ asset('img/product-img/ps10.jpg') }} alt="">
                <a href="#">21 Extremely Funny Thoughts To Celebrate</a>
            </div>

        </div>
    </section>
    
    <!-- =========================
        Footer Fullwidth social area
    ============================== -->
    
    <section class="footer-full-social">
        <div class="container custom-width">
           <div class="row">
                <div class="col-6 col-sm-6 col-md-4 col-xl-2">
                    <div class="sin-fw-social fb-fw">
                       <a href="#"><i class="fa fa-facebook" aria-hidden="true"></i>Facebook</a>
                    </div>
                </div>
                
                <div class="col-6 col-sm-6 col-md-4 col-xl-2">
                    <div class="sin-fw-social tw-fw">
                       <a href="#"><i class="fa fa-twitter" aria-hidden="true"></i>Twitter</a>
                    </div>
                </div>
                
                <div class="col-6 col-sm-6 col-md-4 col-xl-2">
                    <div class="sin-fw-social ins-fw">
                       <a href="#"><i class="fa fa-instagram" aria-hidden="true"></i>Instagram</a>
                    </div>
                </div>
                
                <div class="col-6 col-sm-6 col-md-4 col-xl-2">
                    <div class="sin-fw-social lin-fw">
                       <a href="#"><i class="fa fa-linkedin-square" aria-hidden="true"></i>Linkedin</a>
                    </div>
                </div>
                
                <div class="col-6 col-sm-6 col-md-4 col-xl-2">
                    <div class="sin-fw-social tum-fw">
                       <a href="#"><i class="fa fa-tumblr-square" aria-hidden="true"></i>Tumblr</a>
                    </div>
                </div>
                
                <div class="col-6 col-sm-6 col-md-4 col-xl-2">
                    <div class="sin-fw-social red-fw">
                       <a href="#"><i class="fa fa-reddit" aria-hidden="true"></i>Reddit</a>
                    </div>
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
    <section class="copyright wow fadeInUp animated" data-wow-delay="1500ms">
	    <div class="container-fluid custom-width">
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


