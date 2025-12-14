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
        Breadcrumb Section
    ============================== -->
    <section class="blog-slider-tow-grid wd-slider-section">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="text-center">
						<h1 class="wishlist-slider-title">Shortcode for Product Compare area</h1>
	                </div>
				</div>
			</div>
		</div>
    </section>


    <!-- =========================
        Product Details Section
    ============================== -->
    <section class="product-details">
    	<div class="container">
            <div class="row compare-folding-section">
                <div class="col-12 text-center">
                    <h2 class="compare-folding-title">Compare Product Area One</h2>
                    
                </div>
            </div>
			<div class="row compare-products">
				<div class="col-12 p0">
                    <table class="col-md-12 p0 table table-responsive">
                        <tbody>
                            <tr>
                                <td>
                                    <div class="choose-market text-center">
										<div class="compare-product-add">
											<i class="fa fa-hand-o-right" aria-hidden="true"></i>
											<h6 class="compare-product-tile">Compare product</h6>
											<p><u>5 products added</u></p>
										</div>
                                    </div>

                                </td>
                                <td class="compare-details-section">
                                    <img src="{{ asset('img/compare/compare-img-1.jpg') }}" class="figure-img img-fluid" alt="compare">
                                    <div class="product-detail-ph">
                                        <button type="button" class="btn btn-info product-detail-collapse" data-toggle="collapse" data-target="#product-detail-1">Product Details <i class="fa fa-bars float-right" aria-hidden="true"></i></button>
                                        <div id="product-detail-1" class="collapse">
                                            <div class="compare-price text-center">
                                                <h6 class="compare-details-title">Visual D300S</h6>
                                                <ul class="full-specifiction">
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Brand Name : Asus</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Release Date : 2018</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Release Date : 2018</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Google Play: Yes</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Unlock Phones: Yes</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Talk Time: 4-6h</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Battery Type: Not Detachable</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Size: 154.6x75.2x8.35mm</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Display Resolution: 1920x1080</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Battery Capacity(mAh): 4000mAh</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>CPU Manufacturer: Qualcomm</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-6">
                                                            <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>CPU: Octa Core</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-6">
                                                            <p>ROM: 16G</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-6">
                                                            <p>SlotsDesign: Bar</p>
                                                        </div>
                                                    </li>
                                                </ul>
												<div class="compare-details-price">
													<a href="https://www.amazon.com/" target="_blank" class="btn btn-primary btn-sm compare-details-btn">
														<p class="pull-left">Buy now</p>
														<img src="{{ asset('img/compare/btn-img-1.png') }}" class="figure-img img-fluid" alt="compare">
														<p class="pull-right">$299</p>
													</a>
													<img src="{{ asset('img/compare/best-price.png') }}" class="figure-img img-fluid" alt="compare">
												</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="compare-price text-center product-detail-desktop">
                                        <h6 class="compare-details-title">Visual D300S</h6>
                                        <ul class="full-specifiction">
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Brand Name : Asus</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Release Date : 2018</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Release Date : 2018</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Google Play: Yes</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Unlock Phones: Yes</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Talk Time: 4-6h</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Battery Type: Not Detachable</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Size: 154.6x75.2x8.35mm</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Display Resolution: 1920x1080</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Battery Capacity(mAh): 4000mAh</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>CPU Manufacturer: Qualcomm</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-6">
                                                    <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>CPU: Octa Core</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-6">
                                                    <p>ROM: 16G</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-6">
                                                    <p>SlotsDesign: Bar</p>
                                                </div>
                                            </li>
                                        </ul>
										<div class="compare-details-price">
											<a href="https://www.amazon.com/" target="_blank" class="btn btn-primary btn-sm compare-details-btn">
                                                <div class="d-flex justify-content-between">
    												<p class="pull-left">Buy now</p>
    												<img src="{{ asset('img/compare/btn-img-1.png') }}" class="figure-img img-fluid" alt="compare">
    												<p class="pull-right">$299</p>
                                                </div>
											</a>
											<img src="{{ asset('img/compare/best-price.png') }}" class="figure-img img-fluid" alt="compare">
										</div>
                                    </div>
                                </td>
                                <td class="compare-details-section">
                                    <img src="{{ asset('img/compare/compare-img-2.jpg') }}" class="figure-img img-fluid" alt="compare">
                                    <div class="product-detail-ph">
                                        <button type="button" class="btn btn-info product-detail-collapse" data-toggle="collapse" data-target="#product-detail-2">Product Details <i class="fa fa-bars float-right" aria-hidden="true"></i></button>
                                        <div id="product-detail-2" class="collapse">
                                            <div class="compare-price text-center">
                                                <h6 class="compare-details-title">Visual D300S</h6>
                                                <ul class="full-specifiction">
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Brand Name : Asus</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Release Date : 2018</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Release Date : 2018</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Google Play: Yes</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Unlock Phones: Yes</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Talk Time: 4-6h</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Battery Type: Not Detachable</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Size: 154.6x75.2x8.35mm</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Display Resolution: 1920x1080</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Battery Capacity(mAh): 4000mAh</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>CPU Manufacturer: Qualcomm</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-6">
                                                            <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>CPU: Octa Core</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-6">
                                                            <p>ROM: 16G</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-6">
                                                            <p>SlotsDesign: Bar</p>
                                                        </div>
                                                    </li>
                                                </ul>
												<div class="compare-details-price">
													<a href="https://www.ebay.com/" target="_blank" class="btn btn-primary btn-sm compare-details-btn">
														<p class="pull-left">Buy now</p>
														<img src="{{ asset('img/compare/btn-img-2.png') }}" class="figure-img img-fluid" alt="compare">
														<p class="pull-right">$299</p>
													</a>
												</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="compare-price text-center product-detail-desktop">
                                        <h6 class="compare-details-title">Visual D300S</h6>
                                        <ul class="full-specifiction">
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Brand Name : Asus</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Release Date : 2018</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Release Date : 2018</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Google Play: Yes</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Unlock Phones: Yes</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Talk Time: 4-6h</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Battery Type: Not Detachable</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Size: 154.6x75.2x8.35mm</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Display Resolution: 1920x1080</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Battery Capacity(mAh): 4000mAh</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>CPU Manufacturer: Qualcomm</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-6">
                                                    <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>CPU: Octa Core</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-6">
                                                    <p>ROM: 16G</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-6">
                                                    <p>SlotsDesign: Bar</p>
                                                </div>
                                            </li>
                                        </ul>
										<div class="compare-details-price">
											<a href="https://www.ebay.com/" target="_blank" class="btn btn-primary btn-sm compare-details-btn">
                                                <div class="d-flex justify-content-between">
    												<p class="pull-left">Buy now</p>
    												<img src="{{ asset('img/compare/btn-img-2.png') }}" class="figure-img img-fluid" alt="compare">
    												<p class="pull-right">$299</p>
                                                </div>
											</a>
										</div>
                                    </div>
                                </td>
                                <td class="compare-details-section">
                                    <img src="{{ asset('img/compare/compare-img-3.jpg') }}" class="figure-img img-fluid" alt="compare">
                                    <div class="product-detail-ph">
                                        <button type="button" class="btn btn-info product-detail-collapse" data-toggle="collapse" data-target="#product-detail-3">Product Details <i class="fa fa-bars float-right" aria-hidden="true"></i></button>
                                        <div id="product-detail-3" class="collapse">
                                            <div class="compare-price text-center">
                                                <h6 class="compare-details-title">Visual D300S</h6>
                                                <ul class="full-specifiction">
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Brand Name : Asus</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Release Date : 2018</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Release Date : 2018</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Google Play: Yes</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Unlock Phones: Yes</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Talk Time: 4-6h</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Battery Type: Not Detachable</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Size: 154.6x75.2x8.35mm</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Display Resolution: 1920x1080</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Battery Capacity(mAh): 4000mAh</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>CPU Manufacturer: Qualcomm</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-6">
                                                            <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>CPU: Octa Core</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-6">
                                                            <p>ROM: 16G</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-6">
                                                            <p>SlotsDesign: Bar</p>
                                                        </div>
                                                    </li>
                                                </ul>
										<div class="compare-details-price">
											<a href="https://www.Elipkart.com/" target="_blank" class="btn btn-primary btn-sm compare-details-btn">
												<p class="pull-left">Buy now</p>
												<img src="{{ asset('img/compare/btn-img-3.png') }}" class="figure-img img-fluid" alt="compare">
												<p class="pull-right">$299</p>
											</a>
										</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="compare-price text-center product-detail-desktop">
                                        <h6 class="compare-details-title">Visual D300S</h6>
                                        <ul class="full-specifiction">
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Brand Name : Asus</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Release Date : 2018</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Release Date : 2018</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Google Play: Yes</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Unlock Phones: Yes</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Talk Time: 4-6h</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Battery Type: Not Detachable</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Size: 154.6x75.2x8.35mm</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Display Resolution: 1920x1080</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Battery Capacity(mAh): 4000mAh</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>CPU Manufacturer: Qualcomm</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-6">
                                                    <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>CPU: Octa Core</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-6">
                                                    <p>ROM: 16G</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-6">
                                                    <p>SlotsDesign: Bar</p>
                                                </div>
                                            </li>
                                        </ul>
										<div class="compare-details-price">
											<a href="https://www.Elipkart.com/" target="_blank" class="btn btn-primary btn-sm compare-details-btn">
                                                <div class="d-flex justify-content-between">
    												<p class="pull-left">Buy now</p>
    												<img src="{{ asset('img/compare/btn-img-3.png') }}" class="figure-img img-fluid" alt="compare">
    												<p class="pull-right">$299</p>
                                                </div>
											</a>
										</div>
                                    </div>
                                </td>
                                <td class="compare-details-section">
                                    <img src="{{ asset('img/compare/compare-img-4.jpg') }}" class="figure-img img-fluid" alt="compare">
                                    <div class="product-detail-ph">
                                        <button type="button" class="btn btn-info product-detail-collapse" data-toggle="collapse" data-target="#product-detail-4">Product Details <i class="fa fa-bars float-right" aria-hidden="true"></i></button>
                                        <div id="product-detail-4" class="collapse">
                                            <div class="compare-price text-center">
                                                <h6 class="compare-details-title">Visual D300S</h6>
                                                <ul class="full-specifiction">
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Brand Name : Asus</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Release Date : 2018</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Release Date : 2018</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Google Play: Yes</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Unlock Phones: Yes</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Talk Time: 4-6h</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Battery Type: Not Detachable</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Size: 154.6x75.2x8.35mm</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Display Resolution: 1920x1080</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Battery Capacity(mAh): 4000mAh</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>CPU Manufacturer: Qualcomm</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-6">
                                                            <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>CPU: Octa Core</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-6">
                                                            <p>ROM: 16G</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-6">
                                                            <p>SlotsDesign: Bar</p>
                                                        </div>
                                                    </li>
                                                </ul>
										<div class="compare-details-price">
											<a href="https://www.aliexpress.com/" target="_blank" class="btn btn-primary btn-sm compare-details-btn">
												<p class="pull-left">Buy now</p>
												<img src="{{ asset('img/compare/btn-img-4.png') }}" class="figure-img img-fluid" alt="compare">
												<p class="pull-right">$299</p>
											</a>
										</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="compare-price text-center product-detail-desktop">
                                        <h6 class="compare-details-title">Visual D300S</h6>
                                        <ul class="full-specifiction">
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Brand Name : Asus</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Release Date : 2018</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Release Date : 2018</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Google Play: Yes</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Unlock Phones: Yes</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Talk Time: 4-6h</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Battery Type: Not Detachable</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Size: 154.6x75.2x8.35mm</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Display Resolution: 1920x1080</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Battery Capacity(mAh): 4000mAh</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>CPU Manufacturer: Qualcomm</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-6">
                                                    <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>CPU: Octa Core</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-6">
                                                    <p>ROM: 16G</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-6">
                                                    <p>SlotsDesign: Bar</p>
                                                </div>
                                            </li>
                                        </ul>
										<div class="compare-details-price">
											<a href="https://www.aliexpress.com/" target="_blank" class="btn btn-primary btn-sm compare-details-btn">
                                                <div class="d-flex justify-content-between">
    												<p class="pull-left">Buy now</p>
    												<img src="{{ asset('img/compare/btn-img-4.png') }}" class="figure-img img-fluid" alt="compare">
    												<p class="pull-right">$299</p>
                                                </div>
											</a>
										</div>
                                    </div>
                                </td>
                                <td class="compare-details-section">
                                    <img src="{{ asset('img/compare/compare-img-5.jpg') }}" class="figure-img img-fluid" alt="compare">
                                    <div class="product-detail-ph">
                                        <button type="button" class="btn btn-info product-detail-collapse" data-toggle="collapse" data-target="#product-detail-5">Product Details <i class="fa fa-bars float-right" aria-hidden="true"></i></button>
                                        <div id="product-detail-5" class="collapse">
                                            <div class="compare-price text-center">
                                                <h6 class="compare-details-title">Visual D300S</h6>
                                                <ul class="full-specifiction">
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Brand Name : Asus</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Release Date : 2018</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Release Date : 2018</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Google Play: Yes</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Unlock Phones: Yes</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Talk Time: 4-6h</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Battery Type: Not Detachable</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Size: 154.6x75.2x8.35mm</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Display Resolution: 1920x1080</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Battery Capacity(mAh): 4000mAh</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>CPU Manufacturer: Qualcomm</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-6">
                                                            <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-12">
                                                            <p>CPU: Octa Core</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-6">
                                                            <p>ROM: 16G</p>
                                                        </div>
                                                    </li>
                                                    <li class="row">
                                                        <div class="col-6">
                                                            <p>SlotsDesign: Bar</p>
                                                        </div>
                                                    </li>
                                                </ul>
												<div class="compare-details-price">
													<a href="https://www.snapdeal.com/" target="_blank" class="btn btn-primary btn-sm compare-details-btn">
														<p class="pull-left">Buy now</p>
														<img src="{{ asset('img/compare/btn-img-5.png') }}" class="figure-img img-fluid" alt="compare">
														<p class="pull-right">$299</p>
													</a>
												</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="compare-price text-center product-detail-desktop">
                                        <h6 class="compare-details-title">Visual D300S</h6>
                                        <ul class="full-specifiction">
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Brand Name : Asus</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Release Date : 2018</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Release Date : 2018</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Google Play: Yes</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Unlock Phones: Yes</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Talk Time: 4-6h</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Battery Type: Not Detachable</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Size: 154.6x75.2x8.35mm</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Display Resolution: 1920x1080</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Battery Capacity(mAh): 4000mAh</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>CPU Manufacturer: Qualcomm</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-6">
                                                    <p>Feature: Gravity Response,MP3 Playback,Touchscreen,GPS</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-12">
                                                    <p>CPU: Octa Core</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-6">
                                                    <p>ROM: 16G</p>
                                                </div>
                                            </li>
                                            <li class="row">
                                                <div class="col-6">
                                                    <p>SlotsDesign: Bar</p>
                                                </div>
                                            </li>
                                        </ul>
										<div class="compare-details-price">
											<a href="https://www.snapdeal.com/" target="_blank" class="btn btn-primary btn-sm compare-details-btn">
                                                <div class="d-flex justify-content-between">
    												<p class="pull-left">Buy now</p>
    												<img src="{{ asset('img/compare/btn-img-5.png') }}" class="figure-img img-fluid" alt="compare">
    												<p class="pull-right">$299</p>
                                                </div>
											</a>
										</div>


                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="wd-accordion display-none-md">
                      <div class="panel panel-default">
                        <div class="panel-heading" data-acc-link="demo1">Body type <i class="fa fa-caret-down" aria-hidden="true"></i></div>
                        <div class="panel-body acc-open" data-acc-content="demo1">
                            <div id="no-more-tables">
                                <table class="col-md-12 p0 table table-responsive">
                            		<tbody>
                            			<tr>
                            				<td>Body type</td>
                            				<td>Mid-size SLR</td>
                            				<td>Mid-size SLR</td>
                            				<td>Mid-size SLR</td>
                            				<td>Mid-size SLR</td>
                            				<td>Mid-size SLR</td>
                            			</tr>
                            			<tr>
                            				<td>Body material</td>
                            				<td>Carbon fiber, composite</td>
                            				<td>Carbon fiber, composite</td>
                            				<td>Carbon fiber, composite</td>
                            				<td>Carbon fiber, composite</td>
                            				<td>Carbon fiber, composite</td>
                            			</tr>
                            		</tbody>
                            	</table>
                            </div>
                        </div>
                      </div>

                      <div class="panel panel-default">
                        <div class="panel-heading" data-acc-link="demo2">Sensor <i class="fa fa-caret-down" aria-hidden="true"></i></div>
                        <div class="panel-body acc-open" data-acc-content="demo2">
                            <div id="no-more-tables1">
                                <table class="col-md-12 p0 table table-responsive">
                            		<tbody>
                            			<tr>
                            				<td>Max resolution </td>
                            				<td>4288 x 2848</td>
                            				<td>4288 x 2848</td>
                            				<td>4288 x 2848</td>
                            				<td>4288 x 2848</td>
                            				<td>4288 x 2848</td>
                            			</tr>
                            			<tr>
                            				<td>Other resolutions</td>
                            				<td>3216 x 2136, 2144 x 1424</td>
                            				<td>3216 x 2136, 2144 x 1424</td>
                            				<td>3216 x 2136, 2144 x 1424</td>
                            				<td>3216 x 2136, 2144 x 1424</td>
                            				<td>3216 x 2136, 2144 x 1424</td>
                            			</tr>
                            		</tbody>
                            	</table>
                            </div>
                        </div>
                      </div>

                      <div class="panel panel-default">
                        <div class="panel-heading" data-acc-link="demo3">Description <i class="fa fa-caret-down" aria-hidden="true"></i></div>
                        <div class="panel-body acc-open" data-acc-content="demo3">
                            <div id="no-more-tables2">
                                <table class="col-md-12 p0 table table-responsive">
                            		<tbody>
                            			<tr>
                            				<td>Effective pixels</td>
                            				<td>12 megapixels</td>
                            				<td>12 megapixels</td>
                            				<td>12 megapixels</td>
                            				<td>12 megapixels</td>
                            				<td>12 megapixels</td>
                            			</tr>
                            			<tr>
                            				<td>Sensor photo detect</td>
                            				<td>13 megapixels</td>
                            				<td>13 megapixels</td>
                            				<td>13 megapixels</td>
                            				<td>13 megapixels</td>
                            				<td>13 megapixels</td>
                            			</tr>
                            			<tr>
                            				<td>Sensor size</td>
                            				<td>APS-C (23.6 x 15.8 mm)</td>
                            				<td>APS-C (23.6 x 15.8 mm)</td>
                            				<td>APS-C (23.6 x 15.8 mm)</td>
                            				<td>APS-C (23.6 x 15.8 mm)</td>
                            				<td>APS-C (23.6 x 15.8 mm)</td>
                            			</tr>
                            			<tr>
                            				<td>Processor</td>
                            				<td>Expeed</td>
                            				<td>Expeed</td>
                            				<td>Expeed</td>
                            				<td>Expeed</td>
                            				<td>Expeed</td>
                            			</tr>
                            			<tr>
                            				<td>Processor</td>
                            				<td>sRGB, Adobe RGB</td>
                            				<td>sRGB, Adobe RGB</td>
                            				<td>sRGB, Adobe RGB</td>
                            				<td>sRGB, Adobe RGB</td>
                            				<td>sRGB, Adobe RGB</td>
                            			</tr>
                            		</tbody>
                            	</table>
                            </div>
                        </div>
                      </div>

                      <div class="panel panel-default">
                        <div class="panel-heading" data-acc-link="demo4">Storage <i class="fa fa-caret-down" aria-hidden="true"></i></div>
                        <div class="panel-body acc-open" data-acc-content="demo4">
                            <div id="no-more-tables3">
                                <table class="col-md-12 p0 table table-responsive">
                            		<tbody>
                            			<tr>
                            				<td>Storage</td>
                            				<td>4288 x 2848</td>
                            				<td>4288 x 2848</td>
                            				<td>4288 x 2848</td>
                            				<td>4288 x 2848</td>
                            				<td>4288 x 2848</td>
                            			</tr>
                            			<tr>
                            				<td>Screen / viewfinder</td>
                            				<td>3216 x 2136, 2144 x 1424</td>
                            				<td>3216 x 2136, 2144 x 1424</td>
                            				<td>3216 x 2136, 2144 x 1424</td>
                            				<td>3216 x 2136, 2144 x 1424</td>
                            				<td>3216 x 2136, 2144 x 1424</td>
                            			</tr>
                            		</tbody>
                            	</table>
                            </div>
                        </div>
                      </div>

                      <div class="panel panel-default">
                        <div class="panel-heading" data-acc-link="demo5">Screen / viewfinder <i class="fa fa-caret-down" aria-hidden="true"></i></div>
                        <div class="panel-body acc-open" data-acc-content="demo5">
                            <div id="no-more-tables4">
                                <table class="col-md-12 p0 table table-responsive">
                            		<tbody>
                            			<tr>
                            				<td>Max resolution </td>
                            				<td>4288 x 2848</td>
                            				<td>4288 x 2848</td>
                            				<td>4288 x 2848</td>
                            				<td>4288 x 2848</td>
                            				<td>4288 x 2848</td>
                            			</tr>
                            			<tr>
                            				<td>Other resolutions</td>
                            				<td>3216 x 2136, 2144 x 1424</td>
                            				<td>3216 x 2136, 2144 x 1424</td>
                            				<td>3216 x 2136, 2144 x 1424</td>
                            				<td>3216 x 2136, 2144 x 1424</td>
                            				<td>3216 x 2136, 2144 x 1424</td>
                            			</tr>
                            		</tbody>
                            	</table>
                            </div>
                        </div>
                      </div>
                    </div>
				</div>
			</div>
			
    	</div>
    </section>
    
    <section class="compare-2 ">
        <div class="container">
            <div class="row compare-folding-section">
                <h2 class="compare-folding-title">Compare Product area two</h2>
            </div>
            <div class="row compare-products">
                <div class="col-12 p0">
                    <div class="product-info container">
                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-2 col-xl-2 single-compare-product-img text-center">
                                <img src="{{ asset('img/compare/single-product-img-1.jpg') }}" class="figure-img img-fluid" alt="compare">
                                <p>Sanon cybershot x13</p>
                            </div>
                            <div class="col-lg-10 col-xl-10 col-12 col-md-12">
                                <div class="row">
                                    <div class="col-md-12 p0">
                                        <div class="brand-logos">
                                            <ul>
                                                <li>
                                                    <img src="{{ asset('img/compare/single-product-market-1.jpg') }}" class="figure-img img-fluid" alt="compare">
                                                    <ul class="review-content">
                                                        <li>$ 299 - $ 450</li>
                                                        <li>
                                                            <div class="rating">
                                                                <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                                                <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                                                <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                                                <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                                                <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <strong class="active-color">5 <i class="fa fa-star-o" aria-hidden="true"></i></strong>
                                                        </li>
                                                        <li>
                                                            <p> 2 years</p>
                                                        </li>
                                                        <li>
                                                            <div class="green-color"><i class="fa fa-check" aria-hidden="true"></i> In stock</div>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <img src="{{ asset('img/compare/single-product-market-2.jpg') }}" class="figure-img img-fluid" alt="compare">
                                                    <ul class="review-content">
                                                        <li>$ 140 - $ 233</li>
                                                        <li>
                                                            <div class="rating">
                                                                <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                                                <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                                                <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                                                <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                                                <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <strong class="active-color">4 <i class="fa fa-star-o" aria-hidden="true"></i></strong>
                                                        </li>
                                                        <li>
                                                            <p> 2 years</p>
                                                        </li>
                                                        <li>
                                                            <div class="green-color"><i class="fa fa-check" aria-hidden="true"></i> In stock</div>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <img src="{{ asset('img/compare/single-product-market-3.jpg') }}" class="figure-img img-fluid" alt="compare">
                                                    <ul class="review-content">
                                                        <li>$ 80 - $ 100</li>
                                                        <li>
                                                            <div class="rating">
                                                                <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                                                <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                                                <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                                                <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                                                <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <strong class="active-color">3 <i class="fa fa-star-o" aria-hidden="true"></i></strong>
                                                        </li>
                                                        <li>
                                                            <p> 2 years</p>
                                                        </li>
                                                        <li>
                                                            <div class="red-color"><i class="fa fa-times" aria-hidden="true"></i> Out of stock</div>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <img src="{{ asset('img/compare/single-product-market-4.jpg') }}" class="figure-img img-fluid" alt="compare">
                                                    <ul class="review-content">
                                                        <li>$ 90 - $ 120</li>
                                                        <li>
                                                            <div class="rating">
                                                                <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                                                <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                                                <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                                                <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                                                <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <strong class="active-color">2 <i class="fa fa-star-o" aria-hidden="true"></i></strong>
                                                        </li>
                                                        <li>
                                                            <p> 2 years</p>
                                                        </li>
                                                        <li>
                                                            <div class="green-color"><i class="fa fa-check" aria-hidden="true"></i> In stock</div>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <img src="{{ asset('img/compare/single-product-market-5.jpg') }}" class="figure-img img-fluid" alt="compare">
                                                    <ul class="review-content">
                                                        <li>$ 70 - $ 200</li>
                                                        <li>
                                                            <div class="rating">
                                                                <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                                                <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                                                <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                                                <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                                                <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <strong class="active-color">1 <i class="fa fa-star-o" aria-hidden="true"></i></strong>
                                                        </li>
                                                        <li>
                                                            <p> 2 years</p>
                                                        </li>
                                                        <li>
                                                            <div class="red-color"><i class="fa fa-times" aria-hidden="true"></i> Out of stock</div>
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-12 p0">
                                        <div class="product-description">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <ul>
                                                        <li><i class="fa fa-dot-circle-o" aria-hidden="true"></i> Automatically detects the brightness of the surrounding and</li>
                                                        <li><i class="fa fa-dot-circle-o" aria-hidden="true"></i> adjusts the amount of flash and shutter spee</li>
                                                        <li><i class="fa fa-dot-circle-o" aria-hidden="true"></i> quality Double photographing kids, pets and other fast moving</li>
                                                    </ul>
                                                </div>
                                                <div class="col-md-6">
                                                    <ul>
                                                        <li><i class="fa fa-dot-circle-o" aria-hidden="true"></i> Automatically detects the brightness of the surrounding and</li>
                                                        <li><i class="fa fa-dot-circle-o" aria-hidden="true"></i> adjusts the amount of flash and shutter spee</li>
                                                        <li><i class="fa fa-dot-circle-o" aria-hidden="true"></i> quality Double photographing kids, pets and other fast moving</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <table class="col-md-12 p0 table table-responsive compare-products-single-table display-none-md">

                            <tbody>
                                <tr>
                                    <td>Price</td>
                                    <td>$ 299 - $ 450</td>
                                    <td>$ 140 - $ 233</td>
                                    <td>$ 90 - $ 120</td>
                                    <td>$ 80 - $ 100</td>
                                    <td>$ 70 - $ 200</td>
                                </tr>
                                <tr>
                                    <td>Review</td>
                                    <td>
                                        <div class="rating">
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="rating">
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="rating">
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="rating">
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="rating">
                                            <a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                            <a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Average Review</td>
                                    <td><strong class="active-color">5 <i class="fa fa-star-o" aria-hidden="true"></i></strong></td>
                                    <td><strong class="active-color">4 <i class="fa fa-star-o" aria-hidden="true"></i></strong></td>
                                    <td><strong class="active-color">3 <i class="fa fa-star-o" aria-hidden="true"></i></strong></td>
                                    <td><strong class="active-color">2 <i class="fa fa-star-o" aria-hidden="true"></i></strong></td>
                                    <td><strong class="active-color">1 <i class="fa fa-star-o" aria-hidden="true"></i></strong></td>
                                </tr>
                                <tr>
                                    <td>Warranty</td>
                                    <td>2 years</td>
                                    <td>1 years</td>
                                    <td>4 years</td>
                                    <td>2 years</td>
                                    <td>8 years</td>
                                </tr>
                                <tr>
                                    <td>Availability</td>
                                    <td><div class="green-color"><i class="fa fa-check" aria-hidden="true"></i> In stock</div></td>
                                    <td><div class="red-color"><i class="fa fa-times" aria-hidden="true"></i> Out of stock</div></td>
                                    <td><div class="green-color"><i class="fa fa-check" aria-hidden="true"></i> In stock</div></td>
                                    <td><div class="red-color"><i class="fa fa-times" aria-hidden="true"></i> Out of stock</div></td>
                                    <td><div class="green-color"><i class="fa fa-check" aria-hidden="true"></i> In stock</div></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td class="text-center">
                                        <a href="https://www.amazon.com/" target="_blank" class="btn btn-primary select-market-btn">
                                            Buy now <i class="fa fa-angle-right" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <a href="https://www.aliexpress.com/" target="_blank" class="btn btn-primary select-market-btn">
                                            Buy now <i class="fa fa-angle-right" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <a href="https://www.ebay.com/" target="_blank" class="btn btn-primary select-market-btn">
                                            Buy now <i class="fa fa-angle-right" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <a href="https://www.snapdeal.com/" target="_blank" class="btn btn-primary select-market-btn">
                                            Buy now <i class="fa fa-angle-right" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <a href="https://www.Elipkart.com/" target="_blank" class="btn btn-primary select-market-btn">
                                            Buy now <i class="fa fa-angle-right" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>

                    </table>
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
						<h2 class="choose-category-main-title">Recent Product Comparison style three</h2>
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
    				<h2 class="recent-product-title">Compare Product area four</h2>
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
	


    
   <!-- =========================
        Call To Action Section
    ============================== -->
    <section id="call-to-action" class="d-flex align-items-center">
    	<div class="container ">
    		<div class="row ">
    			<div class="col-12 col-md-6">
    				<h2 class="call-to-action-message">The most happy <span class="bold-font">Comparison</span> theme to Build with great <span class="bold-font">Features.</span></h2>
    			</div>
    			<div class="col-12 col-md-6 text-right ">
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


