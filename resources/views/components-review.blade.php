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
    <!-- =========================
        Slider Section
    ============================== -->
    <section id="main-slider-section" class="review-slider-section coupon-bc">
		<div class="container">
			<div class="review-search-slider-section row justify-content-center">
                <div class="col-12 col-lg-12">
                    <h1 class="review-slider-title">Shortcode for review</h1>
                </div>
            </div>
		</div>
    </section>
   <!-- =========================
        Review Section One
    ============================== -->
    <section id="review">
    	<div class="container">
    		<div class="row">
    			<div class="col-md-12">
    				<div class="section-title-center text-center">
    					<h2 class="title bg-white">Shortcode for Review Style One</h2>
    				</div>
    			</div>
    			<div class="col-md-12 col-lg-6">
					<div id="product-review" class="owl-carousel owl-theme product-review wow fadeInLeft animated" data-wow-delay="0ms">
					    <div class="item wd-item">
					    	<img src="{{ asset('img/review/review-img-1.jpg') }}" class="figure-img img-fluid" alt="Product Img">
							<figure class="figure">
								<figcaption class="figure-caption">
									<div class="row">
										<div class="col-md-6 p0 row">
											<div class="col-4 col-md-4">
												<img src="{{ asset('img/review/review-author-img.png') }}" class="figure-img img-fluid" alt="Review Author Image">
											</div>
											<div class="col-8 col-md-8 p0">
												<a href="{{ route('review-left') }}" class="author-name">Robert Strud</a>
												<span class="sub-title">CEO at <a href="https://www.themeim.com/">ThemeIM</a></span>
											</div>
										</div>
										<div class="col-md-6 text-right client-rating">
												<div class="rating inline">
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												</div>
												<h6 class="inline review-point">5</h6>
											<p class="rating-text">Awesome Product</p>
										</div>
										<div class="col-md-12 p0 description">
											<p>Loret occaelit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem.</p>
										</div>
									</div>
								</figcaption>
							</figure>
						</div>
					    <div class="item wd-item">
					    	<img src="{{ asset('img/review/review-img-6.jpg') }}" class="figure-img img-fluid" alt="Product Img">
							<figure class="figure">
								<figcaption class="figure-caption">
									<div class="row">
										<div class="col-md-6 p0 row">
											<div class="col-4 col-md-4">
												<img src="{{ asset('img/review/review-author-img.png') }}" class="figure-img img-fluid" alt="Review Author Image">
											</div>
											<div class="col-8 col-md-8 p0">
												<a href="{{ route('review-left') }}" class="author-name">Faisal Kanon</a>
												<span class="sub-title">CEO at <a href="http://www.wditsolution.com/">WD IT SOLUTION</a></span>
											</div>
										</div>
										<div class="col-md-6 text-right client-rating">
												<div class="rating inline">
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
												</div>
												<h6 class="inline review-point">4.5</h6>
											<p class="rating-text">Awesome Product</p>
										</div>
										<div class="col-md-12 p0 description">
											<p>Loret occaelit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem.</p>
										</div>
									</div>
								</figcaption>
							</figure>
						</div>
					</div>
    			</div>
    			<div class="col-md-12 col-lg-6">
				    <!-- =========================
				        Youtube Video Section
				    ============================== -->
					<div data-video="cBNBnpmyGM0" id="video" class="wow fadeInRight animated" data-wow-delay="0ms">
					  <img class="figure-img img-fluid" src="{{ asset('img/0.jpg') }} alt="Use your own screenshot.">
					</div>
    			</div>
    		</div>
    	</div>
    </section>
    
    <div class="sc-header">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2>Shortcode for review Style two</h2>
                </div>
            </div>
        </div>
    </div>
    
    <section class="product-details">
    	<div class="container">
    		<div class="row">
                <div class="col-xl-12">
                   <div class="wd-tab-section">
                    <div class="row tab-rating-bar-section">
                        <div class="col-8 col-md-4 col-lg-4">
                            <img src="{{ asset('img/review-bg.png') }} alt="review-bg">
                            <div class="review-rating text-center">
                                <h1 class="rating">4.5</h1>
                                <p>4 Ratings &amp;
                                0 Reviews</p>
                            </div>
                        </div>
                        <div class="col-12 col-md-3 rating-bar-section">
                            <div class="media rating-star-area">
                                <p>5 <i class="fa fa-star" aria-hidden="true"></i></p>
                                <div class="media-body rating-bar">
                                    <div class="progress wd-progress">
                                        <div class="progress-bar wd-bg-green" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="media rating-star-area">
                                <p>4 <i class="fa fa-star" aria-hidden="true"></i></p>
                                <div class="media-body rating-bar">
                                    <div class="progress wd-progress">
                                        <div class="progress-bar wd-bg-green" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="media rating-star-area">
                                <p>3 <i class="fa fa-star" aria-hidden="true"></i></p>
                                <div class="media-body rating-bar">
                                    <div class="progress wd-progress">
                                        <div class="progress-bar wd-bg-green" role="progressbar" style="width: 50%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="media rating-star-area">
                                <p>2 <i class="fa fa-star" aria-hidden="true"></i></p>
                                <div class="media-body rating-bar">
                                    <div class="progress wd-progress">
                                        <div class="progress-bar wd-bg-yellow" role="progressbar" style="width: 35%" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="media rating-star-area">
                                <p>1 <i class="fa fa-star" aria-hidden="true"></i></p>
                                <div class="media-body rating-bar">
                                    <div class="progress wd-progress">
                                        <div class="progress-bar wd-bg-red" role="progressbar" style="width: 25%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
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
    
    <div class="sc-header">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2>Shortcode for review Style three</h2>
                </div>
            </div>
        </div>
    </div>
    
    <!-- =========================
        Product Details Section
    ============================== -->
    <section class="product-details">
    	<div class="container">
    		<div class="row">
				<div class="col-12">
				<div class="wd-tab-section">

					<div class="tab-pane reviews-section reviews">
						<div class="row">
							<div class="col-12">
								<div class="reviews-market">
									<div class="reviews-title text-center">
										<h3>Ratings and Reviews From Market</h3>
										<hr>
									</div>
									<!-- 
										=================================
										Review Our Market
										=================================
									-->
									<div class="star-view-market">
										<div class="row">
											<div class="col-6 col-md-3 col-lg-2">
												<img src="{{ asset('img/client/reviews-star-img1.png') }} alt="client-img">
												<span class="badge badge-secondary wd-star-market-badge text-uppercase">4.5</span>
												<div class="rating-market-section">
													<div class="rating-star">
														<div class="review-rating-yellow-5"></div><span class="rating-number">5</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-yellow-4"></div><span class="rating-number">4</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-yellow-3"></div><span class="rating-number">3</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-yellow-2"></div><span class="rating-number">2</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-yellow-1"></div><span class="rating-number">2</span>
													</div>
												</div>
											</div>
											<div class="col-6 col-md-3 col-lg-2">
												<img src="{{ asset('img/client/reviews-star-img2.png') }} alt="client-img">
												<span class="badge badge-secondary wd-star-market-badge text-uppercase">5.0</span>
												<div class="rating-market-section">
													<div class="rating-star">
														<div class="review-rating-blue-5"></div><span class="rating-number">5</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-blue-4"></div><span class="rating-number">4</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-blue-3"></div><span class="rating-number">2</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-blue-2"></div><span class="rating-number">3</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-blue-1"></div><span class="rating-number">4</span>
													</div>
												</div>
											</div>
											<div class="col-6 col-md-3 col-lg-2">
												<img src="{{ asset('img/client/reviews-star-img3.png') }} alt="client-img">
												<span class="badge badge-secondary wd-star-market-badge text-uppercase">4.5</span>
												<div class="rating-market-section">
													<div class="rating-star">
														<div class="review-rating-red-5"></div><span class="rating-number">5</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-red-4"></div><span class="rating-number">2</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-red-3"></div><span class="rating-number">3</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-red-2"></div><span class="rating-number">4</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-red-1"></div><span class="rating-number">5</span>
													</div>
												</div>
											</div>
											<div class="col-6 col-md-3 col-lg-2">
												<img src="{{ asset('img/client/reviews-star-img4.png') }} alt="client-img">
												<span class="badge badge-secondary wd-star-market-badge text-uppercase">4.5</span>
												<div class="rating-market-section">
													<div class="rating-star">
														<div class="review-rating-green-5"></div><span class="rating-number">5</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-green-4"></div><span class="rating-number">1</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-green-3"></div><span class="rating-number">5</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-green-2"></div><span class="rating-number">3</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-green-1"></div><span class="rating-number">2</span>
													</div>
												</div>
											</div>
											<div class="col-6 col-md-3 col-lg-2">
												<img src="{{ asset('img/client/reviews-star-img5.png') }} alt="client-img">
												<span class="badge badge-secondary wd-star-market-badge text-uppercase">4.5</span>
												<div class="rating-market-section">
													<div class="rating-star">
														<div class="review-rating-dark-yellow-5"></div><span class="rating-number">5</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-dark-yellow-4"></div><span class="rating-number">4</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-dark-yellow-3"></div><span class="rating-number">3</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-dark-yellow-2"></div><span class="rating-number">2</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-dark-yellow-1"></div><span class="rating-number">3</span>
													</div>
												</div>
											</div>
											<div class="col-6 col-md-3 col-lg-2">
												<img src="{{ asset('img/client/reviews-star-img6.png') }} alt="client-img">
												<span class="badge badge-secondary wd-star-market-badge text-uppercase">4.5</span>
												<div class="rating-market-section">
													<div class="rating-star">
														<div class="review-rating-light-yellow-5"></div><span class="rating-number">5</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-light-yellow-4"></div><span class="rating-number">4</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-light-yellow-3"></div><span class="rating-number">3</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-light-yellow-2"></div><span class="rating-number">2</span>
													</div>
													<div class="rating-star">
														<div class="review-rating-light-yellow-1"></div><span class="rating-number">3</span>
													</div>
												</div>
											</div>
										</div>
									</div>
									<hr>
									

									
								</div>
							</div>
						</div>
					</div>

				   </div>
				</div>
			</div>
			
    	</div>
    </section>
    
    
    <div class="sc-header">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2>Shortcode for review Style four</h2>
                </div>
            </div>
        </div>
    </div>
    
    
    
    <!-- =========================
        Product Details Section
    ============================== -->
    <section class="product-details">
    	<div class="container">
    		
			<div class="row">
				<div class="col-12">
				<div class="wd-tab-section">

					<div class="tab-pane reviews-section" id="reviews">
						<div class="row">
							<div class="col-12">
								<div class="reviews-market">
									<div class="review-our-product text-left row">
										<div class="col-12 review-our-product-area">
											<div class="row">
												<div class="col-12 col-md-6">
													<div class="row">
														<div class="col-12">
															<div class="media">
															  <div class="media-left media-middle">
															    <a href="#">
															      <img class="media-object" src="{{ asset('img/client/client-img-1.png') }} alt="client-img">
															    </a>
															  </div>
															  <div class="media-body">
															    <h4 class="media-heading client-title">Mohammad Shohag</h4>
																<div class="client-subtitle">Affiliate at <a href="#">Market 1</a></div>
															  </div>
															</div>
														</div>
													</div>
												</div>
												<div class="col-12 col-md-6 review-date-time">
													<p class="review-date">November 17, 2016</p>
													<p class="review-time">at 11:52 pm</p>
												</div>
											</div>
											<div class="row">
												<div class="col-12"></div>
												<div class="col-6 col-md-4">
													<div class="rating-market-section">
														<span class="badge badge-secondary wd-star-market-badge text-uppercase">4.5 <i class="fa fa-star-o" aria-hidden="true"></i></span>
														<div class="rating-star">
															<div class="review-rating-light-yellow-5"></div><span class="rating-number">5</span>
														</div>
														<div class="rating-star">
															<div class="review-rating-light-yellow-4"></div><span class="rating-number">4</span>
														</div>
														<div class="rating-star">
															<div class="review-rating-light-yellow-3"></div><span class="rating-number">3</span>
														</div>
														<div class="rating-star">
															<div class="review-rating-light-yellow-2"></div><span class="rating-number">2</span>
														</div>
														<div class="rating-star">
															<div class="review-rating-light-yellow-1"></div><span class="rating-number">3</span>
														</div>
													</div>
												</div>
												<div class="col-6 col-md-4">
													<div class="client-review-list">
														<div class="media">
														  <div class="media-left media-middle">
														    <a href="#">
														      <img class="media-object" src="{{ asset('img/client/client-list-icon-1.png') }} alt="client-img">
														    </a>
														  </div>
														  <div class="media-body">
														    <h6 class="media-heading">Prons</h6>
														  </div>
														</div>
														<ul class="check-list">
															<li><i class="fa fa-check" aria-hidden="true"></i> All</li>
															<li><i class="fa fa-check" aria-hidden="true"></i> Design</li>
															<li><i class="fa fa-check" aria-hidden="true"></i> Developing</li>
															<li><i class="fa fa-check" aria-hidden="true"></i> Metalic</li>
														</ul>
													</div>
												</div>
												<div class="col-6 col-md-4">
													<div class="client-review-list">
														<div class="media">
														  <div class="media-left media-middle">
														    <a href="#">
														      <img class="media-object" src="{{ asset('img/client/client-list-icon-2.png') }} alt="client-img">
														    </a>
														  </div>
														  <div class="media-body">
														    <h6 class="media-heading">Prons</h6>
														  </div>
														</div>
														<ul class="check-list icon-red">
															<li><i class="fa fa-check" aria-hidden="true"></i> All</li>
															<li><i class="fa fa-check" aria-hidden="true"></i> Design</li>
															<li><i class="fa fa-check" aria-hidden="true"></i> Developing</li>
															<li><i class="fa fa-check" aria-hidden="true"></i> Metalic</li>
														</ul>
													</div>
												</div>
											</div>
										</div>
										<div class="col-12 review-our-product-area">
											<div class="row">
												<div class="col-12 col-md-6">
													<div class="row">
														<div class="col-12">
															<div class="media">
															  <div class="media-left media-middle">
															    <a href="#">
															      <img class="media-object" src="{{ asset('img/client/client-img-1.png') }} alt="client-img">
															    </a>
															  </div>
															  <div class="media-body">
															    <h4 class="media-heading client-title">Mohammad Shohag</h4>
																<div class="client-subtitle">Affiliate at <a href="#">Market 2</a></div>
															  </div>
															</div>
														</div>
													</div>
												</div>
												<div class="col-12 col-md-6 review-date-time">
													<p class="review-date">November 17, 2016</p>
													<p class="review-time">at 11:52 pm</p>
												</div>
											</div>
											<div class="row">
												<div class="col-12"></div>
												<div class="col-6 col-md-4">
													<div class="rating-market-section">
														<span class="badge badge-secondary wd-star-market-badge text-uppercase">4.5 <i class="fa fa-star-o" aria-hidden="true"></i></span>
														<div class="rating-star">
															<div class="review-rating-light-yellow-5"></div><span class="rating-number">5</span>
														</div>
														<div class="rating-star">
															<div class="review-rating-light-yellow-4"></div><span class="rating-number">4</span>
														</div>
														<div class="rating-star">
															<div class="review-rating-light-yellow-3"></div><span class="rating-number">3</span>
														</div>
														<div class="rating-star">
															<div class="review-rating-light-yellow-2"></div><span class="rating-number">2</span>
														</div>
														<div class="rating-star">
															<div class="review-rating-light-yellow-1"></div><span class="rating-number">3</span>
														</div>
													</div>
												</div>
												<div class="col-6 col-md-4">
													<div class="client-review-list">
														<div class="media">
														  <div class="media-left media-middle">
														    <a href="#">
														      <img class="media-object" src="{{ asset('img/client/client-list-icon-1.png') }} alt="client-img">
														    </a>
														  </div>
														  <div class="media-body">
														    <h6 class="media-heading">Prons</h6>
														  </div>
														</div>
														<ul class="check-list">
															<li><i class="fa fa-check" aria-hidden="true"></i> All</li>
															<li><i class="fa fa-check" aria-hidden="true"></i> Design</li>
															<li><i class="fa fa-check" aria-hidden="true"></i> Developing</li>
															<li><i class="fa fa-check" aria-hidden="true"></i> Metalic</li>
														</ul>
													</div>
												</div>
												<div class="col-6 col-md-4">
													<div class="client-review-list">
														<div class="media">
														  <div class="media-left media-middle">
														    <a href="#">
														      <img class="media-object" src="{{ asset('img/client/client-list-icon-2.png') }} alt="client-img">
														    </a>
														  </div>
														  <div class="media-body">
														    <h6 class="media-heading">Prons</h6>
														  </div>
														</div>
														<ul class="check-list icon-red">
															<li><i class="fa fa-check" aria-hidden="true"></i> All</li>
															<li><i class="fa fa-check" aria-hidden="true"></i> Design</li>
															<li><i class="fa fa-check" aria-hidden="true"></i> Developing</li>
															<li><i class="fa fa-check" aria-hidden="true"></i> Metalic</li>
														</ul>
													</div>
												</div>
											</div>
										</div>
									</div>

									<!-- 
										=================================
										Review Comment Section
										=================================
									-->
									<div class="review-comment-section">
										<div class="row">
											<div class="col-12 col-md-12 col-lg-12 col-xl-8">
												<div class="reviews-title leave-opinion">
													<h3>Leave your Opinion here</h3>
												</div>
												<form>
													<div class="row">
														<div class="col-md-6">
															<div class="form-group">
																<label for="first" class="color-black">Name *</label>
																<input type="text" class="form-control" placeholder="" id="first">
															</div>
														</div>

														<div class="col-md-6">
															<div class="form-group">
																<label for="last" class="color-black">Email *</label>
																<input type="email" class="form-control" placeholder="" id="last">
															</div>
														</div>

														<div class="col-md-6">
															<div class="form-group">
																<label for="last" class="color-green">Prons</label>
																	<textarea class="form-control col-md-12" id="exampleFormControlTextarea1" placeholder="Write your Opinion here ... "></textarea>
															</div>
														</div>

														<div class="col-md-6">
															<div class="form-group">
																<label for="exampleFormControlTextarea2" class="color-red">Cons</label>
																<textarea class="form-control col-12" id="exampleFormControlTextarea2" placeholder="Write your Opinion here ... "></textarea>
															</div>
														</div>

														<div class="col-12 col-md-12 product-rating-area">
															<div class="product-rating-ph">
																<div class="rating-area">
																	<div class="d-flex justify-content-between">
																		<p>Camera</p>
																		<div class="rating">
																			<a href="#"><i class="fa fa-star cat-1" aria-hidden="true"></i></a>
																			<a href="#"><i class="fa fa-star cat-2" aria-hidden="true"></i></a>
																			<a href="#"><i class="fa fa-star cat-3" aria-hidden="true"></i></a>
																			<a href="#"><i class="fa fa-star cat-4" aria-hidden="true"></i></a>
																			<a href="#"><i class="fa fa-star cat-5" aria-hidden="true"></i></a>
																		</div>
																	</div>
																	<div class="rating-slider-1"></div>
																</div>
																<div class="rating-area">
																	<div class="d-flex justify-content-between">
																		<p>Video Quality</p>
																		<div class="rating">
																			<a href="#"><i class="fa fa-star cat-2-1" aria-hidden="true"></i></a>
																			<a href="#"><i class="fa fa-star cat-2-2" aria-hidden="true"></i></a>
																			<a href="#"><i class="fa fa-star cat-2-3" aria-hidden="true"></i></a>
																			<a href="#"><i class="fa fa-star cat-2-4" aria-hidden="true"></i></a>
																			<a href="#"><i class="fa fa-star cat-2-5" aria-hidden="true"></i></a>
																		</div>
																	</div>
																	<div class="rating-slider-2"></div>
																</div>
																<div class="rating-area">
																	<div class="d-flex justify-content-between">
																		<p>Box Quality</p>
																		<div class="rating">
																			<a href="#"><i class="fa fa-star cat-3-1" aria-hidden="true"></i></a>
																			<a href="#"><i class="fa fa-star cat-3-2" aria-hidden="true"></i></a>
																			<a href="#"><i class="fa fa-star cat-3-3" aria-hidden="true"></i></a>
																			<a href="#"><i class="fa fa-star cat-3-4" aria-hidden="true"></i></a>
																			<a href="#"><i class="fa fa-star cat-3-5" aria-hidden="true"></i></a>
																		</div>
																	</div>
																	<div class="rating-slider-3"></div>
																</div>
																<div class="rating-area">
																	<div class="d-flex justify-content-between">
																		<p>Video Quality</p>
																		<div class="rating">
																			<a href="#"><i class="fa fa-star cat-4-1" aria-hidden="true"></i></a>
																			<a href="#"><i class="fa fa-star cat-4-2" aria-hidden="true"></i></a>
																			<a href="#"><i class="fa fa-star cat-4-3" aria-hidden="true"></i></a>
																			<a href="#"><i class="fa fa-star cat-4-4" aria-hidden="true"></i></a>
																			<a href="#"><i class="fa fa-star cat-4-5" aria-hidden="true"></i></a>
																		</div>
																	</div>
																	<div class="rating-slider-4"></div>
																</div>
																<div class="rating-area">
																	<div class="d-flex justify-content-between">
																		<p>Box Quality</p>
																		<div class="rating">
																			<a href="#"><i class="fa fa-star cat-5-1" aria-hidden="true"></i></a>
																			<a href="#"><i class="fa fa-star cat-5-2" aria-hidden="true"></i></a>
																			<a href="#"><i class="fa fa-star cat-5-3" aria-hidden="true"></i></a>
																			<a href="#"><i class="fa fa-star cat-5-4" aria-hidden="true"></i></a>
																			<a href="#"><i class="fa fa-star cat-5-5" aria-hidden="true"></i></a>
																		</div>
																	</div>
																	<div class="rating-slider-5"></div>
																</div>
															</div>
														</div>

														<div class="col-md-12">
															<button type="submit" class="btn btn-primary review-comment"><i class="fa fa-check" aria-hidden="true"></i> Post Comment</button>
														</div>
													</div>
												</form>
											</div>

											<div class="col-12 col-md-12 col-lg-12 col-xl-4 product-rating-area">
												<div class="product-rating-list product-rating-desktop">
													<div class="rating-area">
														<div class="d-flex justify-content-between">
															<p>Camera</p>
															<div class="rating">
																<a href="#"><i class="fa fa-star cat-1" aria-hidden="true"></i></a>
																<a href="#"><i class="fa fa-star cat-2" aria-hidden="true"></i></a>
																<a href="#"><i class="fa fa-star cat-3" aria-hidden="true"></i></a>
																<a href="#"><i class="fa fa-star cat-4" aria-hidden="true"></i></a>
																<a href="#"><i class="fa fa-star cat-5" aria-hidden="true"></i></a>
															</div>
														</div>
														<div class="rating-slider-1"></div>
													</div>
													<div class="rating-area">
														<div class="d-flex justify-content-between">
															<p>Video Quality</p>
															<div class="rating">
																<a href="#"><i class="fa fa-star cat-2-1" aria-hidden="true"></i></a>
																<a href="#"><i class="fa fa-star cat-2-2" aria-hidden="true"></i></a>
																<a href="#"><i class="fa fa-star cat-2-3" aria-hidden="true"></i></a>
																<a href="#"><i class="fa fa-star cat-2-4" aria-hidden="true"></i></a>
																<a href="#"><i class="fa fa-star cat-2-5" aria-hidden="true"></i></a>
															</div>
														</div>
														<div class="rating-slider-2"></div>
													</div>
													<div class="rating-area">
														<div class="d-flex justify-content-between">
															<p>Box Quality</p>
															<div class="rating">
																<a href="#"><i class="fa fa-star cat-3-1" aria-hidden="true"></i></a>
																<a href="#"><i class="fa fa-star cat-3-2" aria-hidden="true"></i></a>
																<a href="#"><i class="fa fa-star cat-3-3" aria-hidden="true"></i></a>
																<a href="#"><i class="fa fa-star cat-3-4" aria-hidden="true"></i></a>
																<a href="#"><i class="fa fa-star cat-3-5" aria-hidden="true"></i></a>
															</div>
														</div>
														<div class="rating-slider-3"></div>
													</div>
													<div class="rating-area">
														<div class="d-flex justify-content-between">
															<p>Video Quality</p>
															<div class="rating">
																<a href="#"><i class="fa fa-star cat-4-1" aria-hidden="true"></i></a>
																<a href="#"><i class="fa fa-star cat-4-2" aria-hidden="true"></i></a>
																<a href="#"><i class="fa fa-star cat-4-3" aria-hidden="true"></i></a>
																<a href="#"><i class="fa fa-star cat-4-4" aria-hidden="true"></i></a>
																<a href="#"><i class="fa fa-star cat-4-5" aria-hidden="true"></i></a>
															</div>
														</div>
														<div class="rating-slider-4"></div>
													</div>
													<div class="rating-area">
														<div class="d-flex justify-content-between">
															<p>Box Quality</p>
															<div class="rating">
																<a href="#"><i class="fa fa-star cat-5-1" aria-hidden="true"></i></a>
																<a href="#"><i class="fa fa-star cat-5-2" aria-hidden="true"></i></a>
																<a href="#"><i class="fa fa-star cat-5-3" aria-hidden="true"></i></a>
																<a href="#"><i class="fa fa-star cat-5-4" aria-hidden="true"></i></a>
																<a href="#"><i class="fa fa-star cat-5-5" aria-hidden="true"></i></a>
															</div>
														</div>
														<div class="rating-slider-5"></div>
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
    
    
    
    
    
    <div class="sc-header">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2>Shortcode for review Style Five</h2>
                </div>
            </div>
        </div>
    </div>
    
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

    
    <div class="sc-header">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2>Shortcode for review Style Six</h2>
                </div>
            </div>
        </div>
    </div>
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
    
    
    
    
    
    
    <!--  -->
@endsection


