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
    <section class="wishlist-slider-section  wd-slider-section">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="text-center">
						<h1 class="wishlist-slider-title">Wishlist</h1>
	                    <div class="page-location pt-0">
	                        <ul>
	                            <li><a href="#">
	                                Home <span class="divider">/</span>
	                            </a></li>
	                            <li><a class="page-location-active" href="#">
	                                <span class="active-color">Wishlist</span>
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
        Product Details Section
    ============================== -->
    <section class="product-details wishlist-table">
    	<div class="container">
			<div class="row compare-products">
				<div class="col-12 p0">
			        <div id="no-more-tables">
			            <table class="col-md-12 p0 table table-responsive">
						  <thead>
						    <tr class="wishlist-table-title">
						      <th class="text-center">Remove</th>
						      <th class="text-center">Image</th>
						      <th class="text-center">Product name</th>
						      <th class="text-center">Ratings</th>
						      <th class="text-center">Unit price</th>
						      <th class="text-center">Availability</th>
						      <th class="text-center">Availability</th>
						    </tr>
						  </thead>
			        		<tbody>
			        			<tr>
			        				<td class="text-center remove-icon">
			        					<div class="vertical-center">
			        						<a href="#">
				        						<div class="close-icon">
				        							<i class="fa fa-times" aria-hidden="true"></i>
				        						</div>
			        						</a>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<img src="{{ asset('img/product-img/wishlist-img-1.jpg') }}" class="figure-img img-fluid" alt="product-img">
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<p>Sanon 600D camera</p>
				        				</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="wishlist-ratings">
				        						<strong>4.5</strong>
					        				</div>
											<div class="rating">
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											</div>
										</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="wishlist-price">
			        							<p>$ 20.00</p>
			        						</div>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="green-color"><i class="fa fa-check" aria-hidden="true"></i> In stock</div>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
											<a href="#!" class="btn btn-primary select-market-btn">
											    Go to store <i class="fa fa-arrow-right" aria-hidden="true"></i>
											</a>
										</div>
			        				</td>
			        			</tr>
			        			<tr>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<a href="#">
				        						<div class="close-icon">
				        							<i class="fa fa-times" aria-hidden="true"></i>
				        						</div>
			        						</a>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<img src="{{ asset('img/product-img/wishlist-img-2.jpg') }}" class="figure-img img-fluid" alt="product-img">
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<p>Sanon 600D camera</p>
				        				</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="wishlist-ratings">
				        						<strong>3.5</strong>
					        				</div>
											<div class="rating">
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											</div>
										</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="wishlist-price">
			        							<p>$ 20.00</p>
			        						</div>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="red-color"><i class="fa fa-times" aria-hidden="true"></i> Out of stock</div>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
											<a href="#!" class="btn btn-primary select-market-btn">
											    Go to store <i class="fa fa-arrow-right" aria-hidden="true"></i>
											</a>
										</div>
			        				</td>
			        			</tr>
			        			<tr>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<a href="#">
				        						<div class="close-icon">
				        							<i class="fa fa-times" aria-hidden="true"></i>
				        						</div>
			        						</a>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<img src="{{ asset('img/product-img/wishlist-img-3.jpg') }}" class="figure-img img-fluid" alt="product-img">
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<p>Sanon 600D camera</p>
				        				</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="wishlist-ratings">
				        						<strong>2.5</strong>
					        				</div>
											<div class="rating">
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											</div>
										</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="wishlist-price">
			        							<p>$ 20.00</p>
			        						</div>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="green-color"><i class="fa fa-check" aria-hidden="true"></i> In stock</div>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
											<a href="#!" class="btn btn-primary select-market-btn">
											    Go to store <i class="fa fa-arrow-right" aria-hidden="true"></i>
											</a>
										</div>
			        				</td>
			        			</tr>
			        			<tr>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<a href="#">
				        						<div class="close-icon">
				        							<i class="fa fa-times" aria-hidden="true"></i>
				        						</div>
			        						</a>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<img src="{{ asset('img/product-img/wishlist-img-4.jpg') }}" class="figure-img img-fluid" alt="product-img">
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<p>Sanon 600D camera</p>
				        				</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="wishlist-ratings">
				        						<strong>1.0</strong>
					        				</div>
											<div class="rating">
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											</div>
										</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="wishlist-price">
			        							<p>$ 20.00</p>
			        						</div>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="red-color"><i class="fa fa-times" aria-hidden="true"></i> Out of stock</div>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
											<a href="#!" class="btn btn-primary select-market-btn">
											    Go to store <i class="fa fa-arrow-right" aria-hidden="true"></i>
											</a>
										</div>
			        				</td>
			        			</tr>
			        		</tbody>
			        	</table>
			        </div>
				</div>
			</div>


			<div class="row wishlist-compare-products">
				<div class="col-12 p0">
			        <div id="no-more-tables1">
			            <table class="col-md-12 p0 table table-responsive">
						  <thead class="display-none-wishlist-title">
						    <tr class="wishlist-table-title">
						      <th class="text-center">Remove</th>
						      <th class="text-center">Image</th>
						      <th class="text-center">Product name</th>
						      <th class="text-center">Ratings</th>
						      <th class="text-center">Unit price</th>
						      <th class="text-center">Availability</th>
						      <th class="text-center">Availability</th>
						    </tr>
						  </thead>
			        		<tbody>
			        			<tr>
			        				<td class="text-center remove-icon">
			        					<div class="vertical-center">
			        						<a href="#">
				        						<div class="close-icon">
				        							<i class="fa fa-times" aria-hidden="true"></i>
				        						</div>
			        						</a>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<img src="{{ asset('img/product-img/wishlist-img-1.jpg') }}" class="figure-img img-fluid" alt="product-img">
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<p>Sanon 600D camera</p>
				        				</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="wishlist-ratings">
				        						<strong>4.5</strong>
					        				</div>
											<div class="rating">
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											</div>
										</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="wishlist-price">
			        							<p>$ 20.00</p>
			        						</div>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="green-color"><i class="fa fa-check" aria-hidden="true"></i> In stock</div>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
											<a href="#!" class="btn btn-primary select-market-btn">
											    Go to store <i class="fa fa-arrow-right" aria-hidden="true"></i>
											</a>
										</div>
			        				</td>
			        			</tr>
			        			<tr>
			        				<td class="text-center remove-icon">
			        					<div class="vertical-center">
			        						<a href="#">
				        						<div class="close-icon">
				        							<i class="fa fa-times" aria-hidden="true"></i>
				        						</div>
			        						</a>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<img src="{{ asset('img/product-img/wishlist-img-2.jpg') }}" class="figure-img img-fluid" alt="product-img">
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<p>Sanon 600D camera</p>
				        				</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="wishlist-ratings">
				        						<strong>3.5</strong>
					        				</div>
											<div class="rating">
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											</div>
										</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="wishlist-price">
			        							<p>$ 20.00</p>
			        						</div>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="red-color"><i class="fa fa-times" aria-hidden="true"></i> Out of stock</div>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
											<a href="#!" class="btn btn-primary select-market-btn">
											    Go to store <i class="fa fa-arrow-right" aria-hidden="true"></i>
											</a>
										</div>
			        				</td>
			        			</tr>
			        			<tr>
			        				<td class="text-center remove-icon">
			        					<div class="vertical-center">
			        						<a href="#">
				        						<div class="close-icon">
				        							<i class="fa fa-times" aria-hidden="true"></i>
				        						</div>
			        						</a>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<img src="{{ asset('img/product-img/wishlist-img-3.jpg') }}" class="figure-img img-fluid" alt="product-img">
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<p>Sanon 600D camera</p>
				        				</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="wishlist-ratings">
				        						<strong>2.5</strong>
					        				</div>
											<div class="rating">
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											</div>
										</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="wishlist-price">
			        							<p>$ 20.00</p>
			        						</div>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="green-color"><i class="fa fa-check" aria-hidden="true"></i> In stock</div>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
											<a href="#!" class="btn btn-primary select-market-btn">
											    Go to store <i class="fa fa-arrow-right" aria-hidden="true"></i>
											</a>
										</div>
			        				</td>
			        			</tr>
			        			<tr>
			        				<td class="text-center remove-icon">
			        					<div class="vertical-center">
			        						<a href="#">
				        						<div class="close-icon">
				        							<i class="fa fa-times" aria-hidden="true"></i>
				        						</div>
			        						</a>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<img src="{{ asset('img/product-img/wishlist-img-4.jpg') }}" class="figure-img img-fluid" alt="product-img">
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<p>Sanon 600D camera</p>
				        				</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="wishlist-ratings">
				        						<strong>1.0</strong>
					        				</div>
											<div class="rating">
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
												<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
											</div>
										</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="wishlist-price">
			        							<p>$ 20.00</p>
			        						</div>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
			        						<div class="red-color"><i class="fa fa-times" aria-hidden="true"></i> Out of stock</div>
			        					</div>
			        				</td>
			        				<td class="text-center">
			        					<div class="vertical-center">
											<a href="#!" class="btn btn-primary select-market-btn">
											    Go to store <i class="fa fa-arrow-right" aria-hidden="true"></i>
											</a>
										</div>
			        				</td>
			        			</tr>
			        		</tbody>
			        	</table>
			        </div>
				</div>
			</div>


			<div class="row related-product">
				<h4 class="related-product-title">Related Items</h4>
				<div id="related-product" class="owl-carousel owl-theme">
	    			<div class="col-12 col-md-12">
						<figure class="figure product-box">
							<div class="product-box-img">
								<img src="{{ asset('img/product-img/product-img-1.jpg') }}" class="figure-img img-fluid" alt="Product Img">
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<a class="btn btn-primary btn-sm" href="#"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</a>
								</div>
							</div>
							<figcaption class="figure-caption text-center">
								<span class="badge badge-secondary wd-badge text-uppercase">New</span>
								<div class="wishlist">
									<i class="fa fa-heart" aria-hidden="true"></i>
								</div>
								<div class="price-start">
									<p>Price start from   <strong class="active-color"><u>$80.00</u> - <u>$75.00</u></strong></p>
								</div>
								<div class="content-excerpt">
									<p>Cras in nunc non ipsum duo cursus ultrices est</p>
								</div>
								<div class="rating">
									<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
									<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
									<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
									<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
									<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
								</div>
								<div class="compare-btn">
									<a class="btn btn-primary btn-sm" href="#"><i class="fa fa-exchange" aria-hidden="true"></i> Add to compare</a>
								</div>
							</figcaption>
						</figure>
	    			</div>
	    			<div class="col-12 col-md-12">
						<figure class="figure product-box">
							<div class="product-box-img">
								<img src="{{ asset('img/product-img/product-img-2.jpg') }}" class="figure-img img-fluid" alt="Product Img">
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<a class="btn btn-primary btn-sm" href="#"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</a>
								</div>
							</div>
							<figcaption class="figure-caption text-center">
								<span class="badge badge-secondary wd-badge text-uppercase">New</span>
								<div class="wishlist">
									<i class="fa fa-heart active-wishlist" aria-hidden="true"></i>
								</div>
								<div class="price-start">
									<p>Price start from   <strong class="active-color"><u>$80.00</u> - <u>$75.00</u></strong></p>
								</div>
								<div class="content-excerpt">
									<p>Cras in nunc non ipsum duo cursus ultrices est</p>
								</div>
								<div class="rating">
									<a class="active-color" href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
									<a class="active-color" href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
									<a class="active-color" href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
									<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
									<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
								</div>
								<div class="compare-btn">
									<a class="btn btn-primary btn-sm" href="#"><i class="fa fa-exchange" aria-hidden="true"></i> Add to compare</a>
								</div>
							</figcaption>
						</figure>
	    			</div>
	    			<div class="col-12 col-md-12">
						<figure class="figure product-box">
							<div class="product-box-img">
								<img src="{{ asset('img/product-img/product-img-3.jpg') }}" class="figure-img img-fluid" alt="Product Img">
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<a class="btn btn-primary btn-sm" href="#"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</a>
								</div>
							</div>
							<figcaption class="figure-caption text-center">
								<span class="badge badge-secondary wd-badge featured-bg-color text-uppercase">Featured</span>
								<div class="wishlist">
									<i class="fa fa-heart" aria-hidden="true"></i>
								</div>
								<div class="price-start">
									<p>Price start from   <strong class="active-color"><u>$80.00</u> - <u>$75.00</u></strong></p>
								</div>
								<div class="content-excerpt">
									<p>Cras in nunc non ipsum duo cursus ultrices est</p>
								</div>
								<div class="rating">
									<a class="active-color" href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
									<a class="active-color" href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
									<a class="active-color" href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
									<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
									<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
								</div>
								<div class="compare-btn">
									<a class="btn btn-primary btn-sm" href="#"><i class="fa fa-exchange" aria-hidden="true"></i> Add to compare</a>
								</div>
							</figcaption>
						</figure>
	    			</div>
	    			<div class="col-12 col-md-12">
						<figure class="figure product-box">
							<div class="product-box-img">
								<img src="{{ asset('img/product-img/product-img-4.jpg') }}" class="figure-img img-fluid" alt="Product Img">
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<a class="btn btn-primary btn-sm" href="#"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</a>
								</div>
							</div>
							<figcaption class="figure-caption text-center">
								<span class="badge badge-secondary wd-badge text-uppercase">New</span>
								<div class="wishlist">
									<i class="fa fa-heart" aria-hidden="true"></i>
								</div>
								<div class="price-start">
									<p>Price start from   <strong class="active-color"><u>$80.00</u> - <u>$75.00</u></strong></p>
								</div>
								<div class="content-excerpt">
									<p>Cras in nunc non ipsum duo cursus ultrices est</p>
								</div>
								<div class="rating">
									<a class="active-color" href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
									<a class="active-color" href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
									<a class="active-color" href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
									<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
									<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
								</div>
								<div class="compare-btn">
									<a class="btn btn-primary btn-sm" href="#"><i class="fa fa-exchange" aria-hidden="true"></i> Add to compare</a>
								</div>
							</figcaption>
						</figure>
	    			</div>
	    			<div class="col-12 col-md-12">
						<figure class="figure product-box">
							<div class="product-box-img">
								<img src="{{ asset('img/product-img/product-img-5.jpg') }}" class="figure-img img-fluid" alt="Product Img">
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<a class="btn btn-primary btn-sm" href="#"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</a>
								</div>
							</div>
							<figcaption class="figure-caption text-center">
								<span class="badge badge-secondary wd-badge text-uppercase">New</span>
								<div class="wishlist">
									<i class="fa fa-heart" aria-hidden="true"></i>
								</div>
								<div class="price-start">
									<p>Price start from   <strong class="active-color"><u>$80.00</u> - <u>$75.00</u></strong></p>
								</div>
								<div class="content-excerpt">
									<p>Cras in nunc non ipsum duo cursus ultrices est</p>
								</div>
								<div class="rating">
									<a class="active-color" href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
									<a class="active-color" href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
									<a class="active-color" href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
									<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
									<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
								</div>
								<div class="compare-btn">
									<a class="btn btn-primary btn-sm" href="#"><i class="fa fa-exchange" aria-hidden="true"></i> Add to compare</a>
								</div>
							</figcaption>
						</figure>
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


