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
    <!--Section End-->

    <!-- =========================
        Main Menu Section
    ============================== -->
    <section id="main-menu" class="sticker-nav">
    	<div class="container">
    		<div class="row">
    			<div class="col-2 col-md-6 col-lg-12 ">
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
                                <li><a href="{{ route('blog-four-left') }}" class="main-menu-list">Blog <i class="fa fa-angle-down angle-down" aria-hidden="true"></i></a>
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
				<div class="col-6 col-md-4 col-lg-5 text-right ext-right p0  d-none ">
					<div class="account-and-search">
						<div class="account-section">
							<button class="btn btn-primary" data-toggle="modal" data-target=".bd-example-modal-lg">
								<i class="fa fa-sign-in" aria-hidden="true"></i>
							</button>

							<div class="modal wd-ph-modal fade bd-example-modal-lg" tabindex="-1" aria-hidden="true">
								<div class="modal-dialog modal-lg">
									<div class="modal-content">
										<div class="container">
											<div class="row text-left">
												<div class="col-md-12 p0">

													<div class="modal-tab-section wd-modal-tabs">
														<ul class="nav nav-tabs wd-modal-tab-menu text-center" id="myTab-account" role="tablist">
															<li class="nav-item">
																<a class="nav-link active" id="login-tab-2" data-toggle="tab" href="#login-2" role="tab" aria-controls="login-2" aria-expanded="true">Login</a>
															</li>
															<li class="nav-item">
																<a class="nav-link" id="sign-up-tab-2" data-toggle="tab" href="#sign-up-2" role="tab" aria-controls="sign-up-2">Sign up</a>
															</li>
														</ul>
														<div class="tab-content" id="myTabContent-account">
															<div class="tab-pane fade show active" id="login-2" role="tabpanel" aria-labelledby="login-tab-2">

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
																	<div class="col-12 col-md-12 col-lg-6 p0">
																		<div class="login-section text-center">
																			<div class="social-media ph-social-media">
																				<a href="#" class="facebook-bg"><i class="fa fa-facebook" aria-hidden="true"></i> Login</a>
																				<a href="#" class="twitter-bg"><i class="fa fa-twitter" aria-hidden="true"></i> Login</a>
																				<a href="#" class="google-bg"><i class="fa fa-google-plus" aria-hidden="true"></i> Login</a>
																			</div>
																			<div class="login-form text-left">
																				<form>
																					<div class="form-group">
																						<label for="exampleInputEmail1">User name</label>
																						<input type="text" class="form-control" id="exampleInputEmail1" placeholder="John mist |">
																					</div>
																					<div class="form-group">
																						<label for="exampleInputPassword1">Password</label>
																						<input type="password" class="form-control" id="exampleInputPassword1" placeholder="*** *** ***">
																					</div>
																					<button type="submit" class="btn btn-primary wd-login-btn">LOGIN</button>

																					<div class="form-check">
																						<label class="form-check-label">
																							<input type="checkbox" class="form-check-input">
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
															<div class="tab-pane fade" id="sign-up-2" role="tabpanel" aria-labelledby="sign-up-tab-2">

																<div class="row">
																	<div class="col-md-12 p0 brand-login-section">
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
																	<div class="col-12 col-md-12 col-lg-6 p0">
																		<div class="sign-up-section text-center">
																			<div class="login-form text-left">
																				<form>
																					<div class="form-group">
																						<label for="exampleInputname-login-in">First name</label>
																						<input type="text" class="form-control" id="exampleInputname-login-in" placeholder="First Name">
																					</div>
																					<div class="form-group">
																						<label for="exampleInputname-login-in-2">Last name</label>
																						<input type="text" class="form-control" id="exampleInputname-login-in-2" placeholder="Last Name">
																					</div>
																					<div class="form-group">
																						<label for="exampleInputEmail-login-in">Email</label>
																						<input type="text" class="form-control" id="exampleInputEmail-login-in" placeholder="Enter you email ...">
																					</div>
																					<div class="form-group">
																						<label for="exampleInputPassword-login-in">Password</label>
																						<input type="password" class="form-control" id="exampleInputPassword-login-in" placeholder="*** *** ***">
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
					</div>
				</div>
			</div>
    	</div>
    </section>


    <!-- =========================
        Slider Section
    ============================== -->
    <section class="blog-slider-tow-grid wd-slider-section">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="text-center">
						<h1 class="wishlist-slider-title">Blog</h1>
	                    <div class="page-location pt-0">
	                        <ul>
	                            <li><a href="#">
	                                Home <span class="divider">/</span>
	                            </a></li>
	                            <li><a class="page-location-active" href="#">
	                                <span class="active-color">Blog full width</span>
	                                <span class="divider">/</span>
	                            </a></li>
	                        </ul>
	                    </div>
                    </div>
				</div>
			</div>
		</div>
    </section>

    <!-- =========================
        Blog Section
    ============================== -->
    <section class="blog-section">
    	<div class="container">
    		<div class="row three-grid">
    			<div class="col-sm-6 col-lg-4">
    				<div class="blog-box">
    					<div class="blog-date text-center">
    						<h2 class="date">25</h2>
    						<h4 class="monthe">March</h4>
    					</div>
    					<div class="blog-img">
    						<img src="{{ asset('img/blog-img/blog-img-10.jpg') }}" class="figure-img img-fluid" alt="blog-img">
    					</div>
    					<div class="blog-meta">
    						<div class="d-flex justify-content-start">
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-like">
		    							<i class="fa fa-thumbs-up" aria-hidden="true"></i>
		    							115
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="comment">
		    							<i class="fa fa-commenting" aria-hidden="true"></i>
		    							59
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-share">
		    							<i class="fa fa-share-alt-square" aria-hidden="true"></i>
		    							20
		    						</div>
	    						</a>
    						</div>
    					</div>
    					<div class="blog-content-box">
    						<a href="{{ route('blog-single') }}"><h4 class="blog-title">Lumia 650 Dual SIM</h4></a>
    						<p class="blog-content">With precision crafted metal frame design, refined performance and Windows 10 built in, it’s the smart choice for your business.</p>
							<div class="raed-more">
								<a class="btn btn-link" href="{{ route('blog-single') }}">
									READ MORE <i class="fa fa-angle-right" aria-hidden="true"></i>
								</a>
							</div>
    					</div>
    				</div>
    			</div>
    			<div class="col-sm-6 col-lg-4">
    				<div class="blog-box">
    					<div class="blog-date text-center">
    						<h2 class="date">25</h2>
    						<h4 class="monthe">March</h4>
    					</div>
    					<div class="blog-img">
    						<img src="{{ asset('img/blog-img/blog-img-9.jpg') }}" class="figure-img img-fluid" alt="blog-img">
    					</div>
    					<div class="blog-meta">
    						<div class="d-flex justify-content-start">
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-like">
		    							<i class="fa fa-thumbs-up" aria-hidden="true"></i>
		    							115
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="comment">
		    							<i class="fa fa-commenting" aria-hidden="true"></i>
		    							59
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-share">
		    							<i class="fa fa-share-alt-square" aria-hidden="true"></i>
		    							20
		    						</div>
	    						</a>
    						</div>
    					</div>
    					<div class="blog-content-box">
    						<a href="{{ route('blog-single') }}"><h4 class="blog-title">Hawlet - Yoga 710 2-in-1 15.6"</h4></a>
    						<p class="blog-content">With precision crafted metal frame design, refined performance and Windows 10 built in, it’s the smart choice for your business.</p>
							<div class="raed-more">
								<a class="btn btn-link" href="{{ route('blog-single') }}">
									READ MORE <i class="fa fa-angle-right" aria-hidden="true"></i>
								</a>
							</div>
    					</div>
    				</div>
    			</div>
    			<div class="col-sm-6 col-lg-4">
    				<div class="blog-box">
    					<div class="blog-date text-center">
    						<h2 class="date">25</h2>
    						<h4 class="monthe">March</h4>
    					</div>
    					<div class="blog-img">
    						<img src="{{ asset('img/blog-img/blog-img-11.jpg') }}" class="figure-img img-fluid" alt="blog-img">
    					</div>
    					<div class="blog-meta">
    						<div class="d-flex justify-content-start">
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-like">
		    							<i class="fa fa-thumbs-up" aria-hidden="true"></i>
		    							115
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="comment">
		    							<i class="fa fa-commenting" aria-hidden="true"></i>
		    							59
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-share">
		    							<i class="fa fa-share-alt-square" aria-hidden="true"></i>
		    							20
		    						</div>
	    						</a>
    						</div>
    					</div>
    					<div class="blog-content-box">
    						<a href="{{ route('blog-single') }}"><h4 class="blog-title">Hawlet - Yoga 710 2-in-1 15.6"</h4></a>
    						<p class="blog-content">With precision crafted metal frame design, refined performance and Windows 10 built in, it’s the smart choice for your business.</p>
							<div class="raed-more">
								<a class="btn btn-link" href="{{ route('blog-single') }}">
									READ MORE <i class="fa fa-angle-right" aria-hidden="true"></i>
								</a>
							</div>
    					</div>
    				</div>
    			</div>
    			<div class="col-sm-6 col-lg-4">
    				<div class="blog-box">
    					<div class="blog-date text-center">
    						<h2 class="date">25</h2>
    						<h4 class="monthe">March</h4>
    					</div>
    					<div class="blog-img">
    						<img src="{{ asset('img/blog-img/blog-img-12.jpg') }}" class="figure-img img-fluid" alt="blog-img">
    					</div>
    					<div class="blog-meta">
    						<div class="d-flex justify-content-start">
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-like">
		    							<i class="fa fa-thumbs-up" aria-hidden="true"></i>
		    							115
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="comment">
		    							<i class="fa fa-commenting" aria-hidden="true"></i>
		    							59
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-share">
		    							<i class="fa fa-share-alt-square" aria-hidden="true"></i>
		    							20
		    						</div>
	    						</a>
    						</div>
    					</div>
    					<div class="blog-content-box">
    						<a href="{{ route('blog-single') }}"><h4 class="blog-title">Hawlet - Yoga 710 2-in-1 15.6"</h4></a>
    						<p class="blog-content">With precision crafted metal frame design, refined performance and Windows 10 built in, it’s the smart choice for your business.</p>
							<div class="raed-more">
								<a class="btn btn-link" href="{{ route('blog-single') }}">
									READ MORE <i class="fa fa-angle-right" aria-hidden="true"></i>
								</a>
							</div>
    					</div>
    				</div>
    			</div>
    			<div class="col-sm-6 col-lg-4">
    				<div class="blog-box">
    					<div class="blog-date text-center">
    						<h2 class="date">25</h2>
    						<h4 class="monthe">March</h4>
    					</div>
    					<div class="blog-img">
    						<img src="{{ asset('img/blog-img/blog-img-13.jpg') }}" class="figure-img img-fluid" alt="blog-img">
    					</div>
    					<div class="blog-meta">
    						<div class="d-flex justify-content-start">
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-like">
		    							<i class="fa fa-thumbs-up" aria-hidden="true"></i>
		    							115
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="comment">
		    							<i class="fa fa-commenting" aria-hidden="true"></i>
		    							59
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-share">
		    							<i class="fa fa-share-alt-square" aria-hidden="true"></i>
		    							20
		    						</div>
	    						</a>
    						</div>
    					</div>
    					<div class="blog-content-box">
    						<a href="{{ route('blog-single') }}"><h4 class="blog-title">Hawlet - Yoga 710 2-in-1 15.6"</h4></a>
    						<p class="blog-content">With precision crafted metal frame design, refined performance and Windows 10 built in, it’s the smart choice for your business.</p>
							<div class="raed-more">
								<a class="btn btn-link" href="{{ route('blog-single') }}">
									READ MORE <i class="fa fa-angle-right" aria-hidden="true"></i>
								</a>
							</div>
    					</div>
    				</div>
    			</div>
    			<div class="col-sm-6 col-lg-4">
    				<div class="blog-box">
    					<div class="blog-date text-center">
    						<h2 class="date">25</h2>
    						<h4 class="monthe">March</h4>
    					</div>
    					<div class="blog-img">
    						<img src="{{ asset('img/blog-img/blog-img-14.jpg') }}" class="figure-img img-fluid" alt="blog-img">
    					</div>
    					<div class="blog-meta">
    						<div class="d-flex justify-content-start">
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-like">
		    							<i class="fa fa-thumbs-up" aria-hidden="true"></i>
		    							115
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="comment">
		    							<i class="fa fa-commenting" aria-hidden="true"></i>
		    							59
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-share">
		    							<i class="fa fa-share-alt-square" aria-hidden="true"></i>
		    							20
		    						</div>
	    						</a>
    						</div>
    					</div>
    					<div class="blog-content-box">
    						<a href="{{ route('blog-single') }}"><h4 class="blog-title">Hawlet - Yoga 710 2-in-1 15.6"</h4></a>
    						<p class="blog-content">With precision crafted metal frame design, refined performance and Windows 10 built in, it’s the smart choice for your business.</p>
							<div class="raed-more">
								<a class="btn btn-link" href="{{ route('blog-single') }}">
									READ MORE <i class="fa fa-angle-right" aria-hidden="true"></i>
								</a>
							</div>
    					</div>
    				</div>
    			</div>
    			<div class="col-sm-6 col-lg-4">
    				<div class="blog-box">
    					<div class="blog-date text-center">
    						<h2 class="date">25</h2>
    						<h4 class="monthe">March</h4>
    					</div>
    					<div class="blog-img">
    						<img src="{{ asset('img/blog-img/blog-img-15.jpg') }}" class="figure-img img-fluid" alt="blog-img">
    					</div>
    					<div class="blog-meta">
    						<div class="d-flex justify-content-start">
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-like">
		    							<i class="fa fa-thumbs-up" aria-hidden="true"></i>
		    							115
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="comment">
		    							<i class="fa fa-commenting" aria-hidden="true"></i>
		    							59
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-share">
		    							<i class="fa fa-share-alt-square" aria-hidden="true"></i>
		    							20
		    						</div>
	    						</a>
    						</div>
    					</div>
    					<div class="blog-content-box">
    						<a href="{{ route('blog-single') }}"><h4 class="blog-title">Hawlet - Yoga 710 2-in-1 15.6"</h4></a>
    						<p class="blog-content">With precision crafted metal frame design, refined performance and Windows 10 built in, it’s the smart choice for your business.</p>
							<div class="raed-more">
								<a class="btn btn-link" href="{{ route('blog-single') }}">
									READ MORE <i class="fa fa-angle-right" aria-hidden="true"></i>
								</a>
							</div>
    					</div>
    				</div>
    			</div>
    			<div class="col-sm-6 col-lg-4">
    				<div class="blog-box">
    					<div class="blog-date text-center">
    						<h2 class="date">25</h2>
    						<h4 class="monthe">March</h4>
    					</div>
    					<div class="blog-img">
    						<img src="{{ asset('img/blog-img/blog-img-16.jpg') }}" class="figure-img img-fluid" alt="blog-img">
    					</div>
    					<div class="blog-meta">
    						<div class="d-flex justify-content-start">
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-like">
		    							<i class="fa fa-thumbs-up" aria-hidden="true"></i>
		    							115
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="comment">
		    							<i class="fa fa-commenting" aria-hidden="true"></i>
		    							59
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-share">
		    							<i class="fa fa-share-alt-square" aria-hidden="true"></i>
		    							20
		    						</div>
	    						</a>
    						</div>
    					</div>
    					<div class="blog-content-box">
    						<a href="{{ route('blog-single') }}"><h4 class="blog-title">Hawlet - Yoga 710 2-in-1 15.6"</h4></a>
    						<p class="blog-content">With precision crafted metal frame design, refined performance and Windows 10 built in, it’s the smart choice for your business.</p>
							<div class="raed-more">
								<a class="btn btn-link" href="{{ route('blog-single') }}">
									READ MORE <i class="fa fa-angle-right" aria-hidden="true"></i>
								</a>
							</div>
    					</div>
    				</div>
    			</div>
    			<div class="col-sm-6 col-lg-4">
    				<div class="blog-box">
    					<div class="blog-date text-center">
    						<h2 class="date">25</h2>
    						<h4 class="monthe">March</h4>
    					</div>
    					<div class="blog-img">
    						<img src="{{ asset('img/blog-img/blog-img-17.jpg') }}" class="figure-img img-fluid" alt="blog-img">
    					</div>
    					<div class="blog-meta">
    						<div class="d-flex justify-content-start">
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-like">
		    							<i class="fa fa-thumbs-up" aria-hidden="true"></i>
		    							115
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="comment">
		    							<i class="fa fa-commenting" aria-hidden="true"></i>
		    							59
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-share">
		    							<i class="fa fa-share-alt-square" aria-hidden="true"></i>
		    							20
		    						</div>
	    						</a>
    						</div>
    					</div>
    					<div class="blog-content-box">
    						<a href="{{ route('blog-single') }}"><h4 class="blog-title">Hawlet - Yoga 710 2-in-1 15.6"</h4></a>
    						<p class="blog-content">With precision crafted metal frame design, refined performance and Windows 10 built in, it’s the smart choice for your business.</p>
							<div class="raed-more">
								<a class="btn btn-link" href="{{ route('blog-single') }}">
									READ MORE <i class="fa fa-angle-right" aria-hidden="true"></i>
								</a>
							</div>
    					</div>
    				</div>
    			</div>
    			<div class="col-sm-6 col-lg-4">
    				<div class="blog-box">
    					<div class="blog-date text-center">
    						<h2 class="date">25</h2>
    						<h4 class="monthe">March</h4>
    					</div>
    					<div class="blog-img">
    						<img src="{{ asset('img/blog-img/blog-img-18.jpg') }}" class="figure-img img-fluid" alt="blog-img">
    					</div>
    					<div class="blog-meta">
    						<div class="d-flex justify-content-start">
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-like">
		    							<i class="fa fa-thumbs-up" aria-hidden="true"></i>
		    							115
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="comment">
		    							<i class="fa fa-commenting" aria-hidden="true"></i>
		    							59
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-share">
		    							<i class="fa fa-share-alt-square" aria-hidden="true"></i>
		    							20
		    						</div>
	    						</a>
    						</div>
    					</div>
    					<div class="blog-content-box">
    						<a href="{{ route('blog-single') }}"><h4 class="blog-title">Hawlet - Yoga 710 2-in-1 15.6"</h4></a>
    						<p class="blog-content">With precision crafted metal frame design, refined performance and Windows 10 built in, it’s the smart choice for your business.</p>
							<div class="raed-more">
								<a class="btn btn-link" href="{{ route('blog-single') }}">
									READ MORE <i class="fa fa-angle-right" aria-hidden="true"></i>
								</a>
							</div>
    					</div>
    				</div>
    			</div>
    			<div class="col-sm-6 col-lg-4">
    				<div class="blog-box">
    					<div class="blog-date text-center">
    						<h2 class="date">25</h2>
    						<h4 class="monthe">March</h4>
    					</div>
    					<div class="blog-img">
    						<img src="{{ asset('img/blog-img/blog-img-19.jpg') }}" class="figure-img img-fluid" alt="blog-img">
    					</div>
    					<div class="blog-meta">
    						<div class="d-flex justify-content-start">
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-like">
		    							<i class="fa fa-thumbs-up" aria-hidden="true"></i>
		    							115
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="comment">
		    							<i class="fa fa-commenting" aria-hidden="true"></i>
		    							59
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-share">
		    							<i class="fa fa-share-alt-square" aria-hidden="true"></i>
		    							20
		    						</div>
	    						</a>
    						</div>
    					</div>
    					<div class="blog-content-box">
    						<a href="{{ route('blog-single') }}"><h4 class="blog-title">Hawlet - Yoga 710 2-in-1 15.6"</h4></a>
    						<p class="blog-content">With precision crafted metal frame design, refined performance and Windows 10 built in, it’s the smart choice for your business.</p>
							<div class="raed-more">
								<a class="btn btn-link" href="{{ route('blog-single') }}">
									READ MORE <i class="fa fa-angle-right" aria-hidden="true"></i>
								</a>
							</div>
    					</div>
    				</div>
    			</div>
    			<div class="col-sm-6 col-lg-4">
    				<div class="blog-box">
    					<div class="blog-date text-center">
    						<h2 class="date">25</h2>
    						<h4 class="monthe">March</h4>
    					</div>
    					<div class="blog-img">
    						<img src="{{ asset('img/blog-img/blog-img-20.jpg') }}" class="figure-img img-fluid" alt="blog-img">
    					</div>
    					<div class="blog-meta">
    						<div class="d-flex justify-content-start">
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-like">
		    							<i class="fa fa-thumbs-up" aria-hidden="true"></i>
		    							115
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="comment">
		    							<i class="fa fa-commenting" aria-hidden="true"></i>
		    							59
		    						</div>
	    						</a>
	    						<a href="{{ route('blog-single') }}">
		    						<div class="blog-share">
		    							<i class="fa fa-share-alt-square" aria-hidden="true"></i>
		    							20
		    						</div>
	    						</a>
    						</div>
    					</div>
    					<div class="blog-content-box">
    						<a href="{{ route('blog-single') }}"><h4 class="blog-title">Hawlet - Yoga 710 2-in-1 15.6"</h4></a>
    						<p class="blog-content">With precision crafted metal frame design, refined performance and Windows 10 built in, it’s the smart choice for your business.</p>
							<div class="raed-more">
								<a class="btn btn-link" href="{{ route('blog-single') }}">
									READ MORE <i class="fa fa-angle-right" aria-hidden="true"></i>
								</a>
							</div>
    					</div>
    				</div>
    			</div>
    		</div>
    		<div class="row">
    			<div class="col-md-12">
					<div class="float-left">
						<nav class="wd-pagination">
						  <ul class="pagination">
						  	<li class="page-item"><a class="page-link" href="#">First</a></li>
						    <li class="page-item disabled">
						      <a class="page-link" href="#" tabindex="-1"><i class="fa fa-angle-double-left" aria-hidden="true"></i></a>
						    </li>
						    <li class="page-item"><a class="page-link" href="#">1</a></li>
						    <li class="page-item active">
						      <a class="page-link" href="#">2 <span class="sr-only">(current)</span></a>
						    </li>
						    <li class="page-item"><a class="page-link" href="#">3</a></li>
						    <li class="page-item">
						      <a class="page-link" href="#"><i class="fa fa-angle-double-right" aria-hidden="true"></i></a>
						    </li>
						    <li class="page-item"><a class="page-link" href="#">Last</a></li>
						  </ul>
						</nav>
					</div>
    			</div>
    		</div>
    	</div>
    </section>

     <!-- =========================
        Call To Action Section
    ============================== -->
    <section id="call-to-action" class="d-flex align-items-center">
    	<div class="container ">
    		<div class="row ">
    			<div class="col-12 col-md-6">
    				<h2 class="call-to-action-message">The most happy <span class="bold-font">Comparison</span> theme to Build with great <span class="bold-font">Features.</span></h2>
    			</div>
    			<div class="col-12 col-md-6 text-right">
    				<div class="call-to-action-buy-now">
    					<!-- By Theme -->
						<a href="https://themeforest.net/item/mobile-hub-affiliate-website-multivendor-store-and-product-review-html5-template/20880845" class="btn btn-primary wd-shop-btn">
							Purchase Theme <i class="fa fa-arrow-right" aria-hidden="true"></i>
						</a>
					</div>
    			</div>
    		</div>
    	</div>
    </section>

    <!-- =========================
        Details Section
    ============================== -->
    <section id="details">
    	<div class="container">
    		<div class="row wow fadeInLeft animated justify-content-center" data-wow-delay="600ms">
    			<div class="col-10 col-sm-8 col-lg-3 details-box">
    				<div class="row">
    					<div class="col-sm-3 p0 text-center">
    						<div class="details-img">
    							<img class="img-fluid main-hover-icon-compare" src="{{ asset('img/details-img/compare-icon.png') }} alt="compare-icon">
    							<img class="img-fluid hover-icon-compare" src="{{ asset('img/details-img/compare.png') }} alt="compare-icon">
    						</div>
    					</div>
    					<div class="col-sm-9 p0 details-description">
	    					<h6 class="details-title">Lets Compare</h6>
	    					<p>Choose your product with price comparisons make your best deal today</p>
    					</div>
    				</div>
					<div class="arow">
						<img src="{{ asset('img/details-img/angle2.png') }} alt="">
					</div>
    			</div>
    			<div class="col-10 col-sm-8 col-lg-3 details-box">
    				<div class="row">
    					<div class="col-sm-3 p0 text-center">
    						<div class="details-img">
    							<img class="img-fluid main-hover-icon-user" src="{{ asset('img/details-img/review-icon.png') }} alt="review-icon">
    							<img class="img-fluid hover-icon-user" src="{{ asset('img/details-img/user-2.png') }} alt="review-icon">
	    					</div>
    					</div>
    					<div class="col-sm-9 p0 details-description">
	    					<h6 class="details-title">Take Review</h6>
	    					<p>Take your selected product review choose best one</p>
    					</div>
    				</div>
					<div class="arow">
						<img src="{{ asset('img/details-img/angle2.png') }} alt="">
					</div>
    			</div>
    			<div class="col-10 col-sm-8 col-lg-3 details-box">
    				<div class="row">
    					<div class="col-sm-3 p0 text-center">
    						<div class="details-img">
    							<img class="img-fluid main-hover-icon-vendor" src="{{ asset('img/details-img/shop.png') }} alt="vendor-icon">
    							<img class="img-fluid hover-icon-vendor" src="{{ asset('img/details-img/vendor-icon.png') }} alt="vendor-icon">
	    					</div>
    					</div>
    					<div class="col-sm-9 p0 details-description">
	    					<h6 class="details-title">Choose Multi-Vendor Store</h6>
	    					<p>Lets check your product from multivendor store get satisfy.</p>
    					</div>
    				</div>
					<div class="arow">
						<img src="{{ asset('img/details-img/angle2.png') }} alt="">
					</div>
    			</div>
    			<div class="col-10 col-sm-8 col-lg-3 details-box details-active">
    				<div class="text-center">
    					<img class="img-fluid" src="{{ asset('img/details-img/gift-icon.png') }} alt="gift-icon">
    					<h3 class="details-active-title">Enjoy Result</h3>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>

    <!-- =========================
        Subscribe Section
    ============================== -->
    

    <!-- =========================
        Footer Section
    ============================== -->
    
    <!-- =========================
        CopyRight
    ============================== -->
    <section class="copyright wow fadeInUp animated" data-wow-delay="1500ms">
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
    <!-- =========================
    	Main Loding JS Script
    ============================== -->
    
    
    
    
    
    
    <!--  -->
@endsection


