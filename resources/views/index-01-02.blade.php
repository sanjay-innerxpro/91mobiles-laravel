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
    <section id="main-menu" class="sticker-nav">
    	<div class="container-fluid custom-width">
    		<div class="row">
    			<div class="col-2 col-md-6 col-lg-12 p0">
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
				<div class="col-6 col-md-4 col-lg-5 text-right ext-right p0 display-none-xl">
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
						<div class="ph-search">
							<!-- Button trigger modal -->
							<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
								<i class="fa fa-search" aria-hidden="true"></i>
							</button>

							<!-- Modal -->
							<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-hidden="true">
							  <div class="modal-dialog" role="document">
							    <div class="modal-content">
							      <div class="modal-body">
									<div class="input-group wd-btn-group header-search-option-ph">
										<input type="text" class="form-control" placeholder="Search ..." aria-label="Search for...">
										<span class="input-group-btn">
											<button class="btn btn-secondary wd-btn-search" type="button">
												<i class="fa fa-search" aria-hidden="true"></i>
											</button>
										</span>
									</div>
							      </div>
							    </div>
							  </div>
							</div>
						</div>
					</div>
				</div>

				<!-- =========================
					 Cart Out 
				============================== -->
				

    		</div>
    	</div>
    </section>

    <!-- =========================
        Slider Section
    ============================== -->
    <section id="main-slider-section">
    	<div id="main-slider" class="slider-bg1 owl-carousel owl-theme product-review">
			<div class="item slider-bg d-flex align-items-center">
				
            <div class="container">
                <div class="row no-gutters">
                    <div class="slider-text fadeInUp animated order-2 order-sm-1  col-sm-6 col-md-7">
                        <h1 class="slider-title">Get Review <span class="strong">– Lets Compare</span></h1>
                        <p class="slider-content">Comparison Your Product with Best Review from Multi-Vendor Store .<br>
                        Hurry to go affiliate on this day successfully with Mobile Hub Theme.</p>
                        <a href="{{ route('shop') }}" class="btn btn-primary wd-shop-btn slider-btn">
                            Go to store <i class="fa fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div class="col-sm-6 col-md-5 order-1 order-sm-2 slider-img fadeInDown animated">
                        <img src="{{ asset('img/slider-img/slider1.png') }} alt="">
                    </div>
                </div>
            </div>
			</div>
           
            <div class="item slider-bg d-flex align-items-center">
				
				<div class="container">
					<div class="row no-gutters">
						<div class="slider-text fadeInUp animated order-2 order-sm-1 col-sm-6  col-md-7">
							<h1 class="slider-title">Get Review <span class="strong">– Lets Compare</span></h1>
							<p class="slider-content">Comparison Your Product with Best Review from Multi-Vendor Store . <br>
							Hurry to go affiliate on this day successfully with Mobile Hub Theme.</p>
							<a href="{{ route('shop') }}" class="btn btn-primary wd-shop-btn slider-btn">
								Go to store <i class="fa fa-arrow-right" aria-hidden="true"></i>
							</a>
						</div>
						<div class="col-sm-6 col-md-5 order-1 order-sm-2 slider-img-two fadeInDown animated">
						    <img src="{{ asset('img/slider-img/slider2.png') }} alt="">
						</div>
					</div>
				</div>
			</div>
    	</div>
    </section>

    <!-- =========================
        Service  Section
    ============================== -->
    <section class="wd-service">
    	<div class="container-fluid custom-width">
    		<div class="row">
    			<div class="col-6 col-md-6 col-lg-3">
    				<div class="service-box social wow fadeIn animated" data-wow-delay="0.2s">
    					<img src="{{ asset('img/service/social.png') }} alt="social">
    					<div class="box-text d-flex align-items-center">
    						<h5>Social Business</h5>
    					</div>
    					<div class="hover-img">
    						<img src="{{ asset('img/service/social-bg.png') }} alt="social">
    					</div>
    				</div>
    			</div>
    			<div class="col-6 col-md-6 col-lg-3">
    				<div class="service-box price wow fadeIn animated" data-wow-delay="0.4s">
    					<img src="{{ asset('img/service/price.png') }} alt="price">
    					<div class="box-text d-flex align-items-center">
    						<h5>Price Comparison</h5>
	    				</div>
    					<div class="hover-img">
    						<img src="{{ asset('img/service/price-bg.png') }} alt="social">
    					</div>
    				</div>
    			</div>
    			<div class="col-6 col-md-6 col-lg-3">
    				<div class="service-box multivendor wow fadeIn animated" data-wow-delay="0.6s">
    					<img src="{{ asset('img/service/multivendor.png') }} alt="multivendor">
    					<div class="box-text d-flex align-items-center">
    						<h5>Multivendor store</h5>
	    				</div>
    					<div class="hover-img">
    						<img src="{{ asset('img/service/multivendor-bg.png') }} alt="social">
    					</div>
    				</div>
    			</div>
    			<div class="col-6 col-md-6 col-lg-3">
    				<div class="service-box product wow fadeIn animated" data-wow-delay="0.8s">
    					<img src="{{ asset('img/service/product.png') }} alt="product">
    					<div class="box-text d-flex align-items-center">
    						<h5>Product Review</h5>
    					</div>
    					<div class="hover-img">
    						<img src="{{ asset('img/service/product-bg.png') }} alt="social">
    					</div>
    				</div>
    			</div>
    		</div>


    	</div>
    </section>

    <!-- =========================
        Product Section
    ============================== -->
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
    <section id="product-amazon" class="style-fd">
    	<div class="container-fluid custom-width">
    		<div class="row">
    			<div class="col-12">
    				<div class="section-title-center text-left">
    					<h2 class="title pl-0">Market 1 Top Deals</h2>
    				</div>
    			</div>
				<!-- <div class="owl-carousel"> -->
				<div id="product-slider-two" class="owl-carousel owl-theme">
					<div class="item">
						<figure class="figure product-box">
							<div class="product-box-img">
                                <a href="{{ route('product-details') }}">
                                    <img src="{{ asset('img/product-img/product-img-2.jpg') }}" class="figure-img img-fluid" alt="Product Img">
                                </a>
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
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
						<figure class="figure product-box">
							<div class="product-box-img">
		                                <a href="{{ route('product-details') }}">
		                                    <img src="{{ asset('img/product-img/product-img-3sd.jpg') }}" class="figure-img img-fluid" alt="Product Img">
		                                </a>
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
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
					<div class="item">
						<figure class="figure product-box">
							<div class="product-box-img">
		                                <a href="{{ route('product-details') }}">
		                                    <img src="{{ asset('img/product-img/product-img-4.jpg') }}" class="figure-img img-fluid" alt="Product Img">
		                                </a>
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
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
						<figure class="figure product-box">
							<div class="product-box-img">
		                                <a href="{{ route('product-details') }}">
		                                    <img src="{{ asset('img/product-img/product-img-v2-3.jpg') }}" class="figure-img img-fluid" alt="Product Img">
		                                </a>
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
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
					<div class="item">
						<figure class="figure product-box">
							<div class="product-box-img">
		                                <a href="{{ route('product-details') }}">
		                                    <img src="{{ asset('img/product-img/product-img-3s.jpg') }}" class="figure-img img-fluid" alt="Product Img">
		                                </a>
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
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
						<figure class="figure product-box">
							<div class="product-box-img">
		                                <a href="{{ route('product-details') }}">
		                                    <img src="{{ asset('img/product-img/product-img-3.jpg') }}" class="figure-img img-fluid" alt="Product Img">
		                                </a>
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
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
					<div class="item">
						<figure class="figure product-box">
							<div class="product-box-img">
		                                <a href="{{ route('product-details') }}">
		                                    <img src="{{ asset('img/product-img/product-img-4.jpg') }}" class="figure-img img-fluid" alt="Product Img">
		                                </a>
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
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
						<figure class="figure product-box">
							<div class="product-box-img">
		                                <a href="{{ route('product-details') }}">
		                                    <img src="{{ asset('img/product-img/product-img-v2-6.jpg') }}" class="figure-img img-fluid" alt="Product Img">
		                                </a>
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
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
					<div class="item">
						<figure class="figure product-box">
							<div class="product-box-img">
		                                <a href="{{ route('product-details') }}">
		                                    <img src="{{ asset('img/product-img/product-img-v2-7.jpg') }}" class="figure-img img-fluid" alt="Product Img">
		                                </a>
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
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
						<figure class="figure product-box">
							<div class="product-box-img">
		                                <a href="{{ route('product-details') }}">
		                                    <img src="{{ asset('img/product-img/product-img-v2-8.jpg') }}" class="figure-img img-fluid" alt="Product Img">
		                                </a>
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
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
					<div class="item">
						<figure class="figure product-box">
							<div class="product-box-img">
		                                <a href="{{ route('product-details') }}">
		                                    <img src="{{ asset('img/product-img/product-img-v2-1.jpg') }}" class="figure-img img-fluid" alt="Product Img">
		                                </a>
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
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
						<figure class="figure product-box">
							<div class="product-box-img">
		                                <a href="{{ route('product-details') }}">
		                                    <img src="{{ asset('img/product-img/product-img-v2-3.jpg') }}" class="figure-img img-fluid" alt="Product Img">
		                                </a>
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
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
					<div class="item">
						<figure class="figure product-box">
							<div class="product-box-img">
		                                <a href="{{ route('product-details') }}">
		                                    <img src="{{ asset('img/product-img/product-img-10.jpg') }}" class="figure-img img-fluid" alt="Product Img">
		                                </a>
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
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
						<figure class="figure product-box">
							<div class="product-box-img">
		                                <a href="{{ route('product-details') }}">
		                                    <img src="{{ asset('img/product-img/product-img-v2-5.jpg') }}" class="figure-img img-fluid" alt="Product Img">
		                                </a>
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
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
				</div>
    		</div>
    	</div>
    </section>

    <!-- =========================
        Message Section
    ============================== -->
	<section id="message">
		<div class="container-fluid custom-width">
			<div class="row">
				<div class="col-md-7 text-center">
					<div class="wow fadeInUp animated" data-wow-delay="300ms">
						<div class="border-title">
							<h1 class="text-uppercase">MILANCELOS</h1>
						</div>
						<div class="description">
							<p>Pellentesque posuere orci lobortis scelerisque blandit. Donec id tellus lacinia an, tincidunt risus ac, consequat velit. Quisquemos sodales suscipit tortor ditaemcos condimentum lacus meleifend menean viverra auctor </p>
						</div>
						<a href="{{ route('shop') }}" class="btn btn-primary wd-shop-btn">
							Shop Now <i class="fa fa-arrow-right" aria-hidden="true"></i>
						</a>
					</div>
				</div>
			</div>
		</div>
	</section>
    <!-- =========================
        Trending Section
    ============================== -->
    <section id="trending">
    	<div class="container-fluid custom-width">
    		<div class="row">
    			<div class="col-md-12">
    				<div class="section-title-center text-center">
    					<h2 class="title">Trending Now</h2>
    				</div>
    			</div>
				<div id="product-trending-two" class="owl-carousel owl-theme">
	    			<div class="col-md-12">
						<figure class="figure product-box">
							<div class="product-box-img">
                                <a href="{{ route('product-details') }}">
                                    <img src="{{ asset('img/product-img/product-img-v2-9.jpg') }}" class="figure-img img-fluid" alt="Product Img">
                                </a>
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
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
	    			<div class="col-md-12">
						<figure class="figure product-box">
							<div class="product-box-img">
                                <a href="{{ route('product-details') }}">
                                    <img src="{{ asset('img/product-img/product-img-6.jpg') }}" class="figure-img img-fluid" alt="Product Img">
                                </a>
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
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
	    			<div class="col-md-12">
						<figure class="figure product-box wow fadeIn animated" data-wow-delay="600ms">
							<div class="product-box-img">
		                                <a href="{{ route('product-details') }}">
		                                    <img src="{{ asset('img/product-img/product-img-v2-10.jpg') }}" class="figure-img img-fluid" alt="Product Img">
		                                </a>
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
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
	    			<div class="col-md-12">
						<figure class="figure product-box">
							<div class="product-box-img">
		                                <a href="{{ route('product-details') }}">
		                                    <img src="{{ asset('img/product-img/product-img-v2-11.jpg') }}" class="figure-img img-fluid" alt="Product Img">
		                                </a>
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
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
	    			<div class="col-md-12">
						<figure class="figure product-box">
							<div class="product-box-img">
                                <a href="{{ route('product-details') }}">
                                    <img src="{{ asset('img/product-img/product-img-v2-12.jpg') }}" class="figure-img img-fluid" alt="Product Img">
                                </a>
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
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
	    			<div class="col-md-12">
						<figure class="figure product-box">
							<div class="product-box-img">
		                                <a href="{{ route('product-details') }}">
		                                    <img src="{{ asset('img/product-img/product-img-1.jpg') }}" class="figure-img img-fluid" alt="Product Img">
		                                </a>
							</div>
							<div class="quick-view-btn">
								<div class="compare-btn">
									<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg-product-1"><i class="fa fa-eye" aria-hidden="true"></i> Quick view</button>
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
							<div id="product-view" class="product-view owl-carousel owl-theme">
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
    <section id="review">
    	<div class="container-fluid custom-width">
    		<div class="row">
    			<div class="col-md-12">
    				<div class="section-title-center text-center">
    					<h2 class="title bg-white">Best Product Review</h2>
    				</div>
    			</div>
    			<div class="col-md-12 col-lg-6">
					<div id="product-review" class="owl-carousel owl-theme product-review wow fadeInLeft animated" data-wow-delay="0ms">
					    <div class="item wd-item">
					    	<img src="{{ asset('img/review/review-img-v2-1.jpg') }}" class="figure-img img-fluid" alt="Product Img">
							<figure class="figure">
								<figcaption class="figure-caption">
									<div class="row">
										<div class="col-md-6 p0 row">
											<div class="col-4 col-md-4">
												<img src="{{ asset('img/review/review-author-img.png') }}" class="figure-img img-fluid" alt="Review Author Image">
											</div>
											<div class="col-8 col-md-8 p0">
												<a href="{{ route('review-left') }}" class="author-name">Kitty Yan</a>
												<span class="sub-title">Ceo at <a href="https://www.themeim.com">ThemeIM</a></span>
											</div>
										</div>
										<div class="col-md-6 text-right client-rating">
												<div class="rating inline">
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
												</div>
												<h6 class="inline review-point">4.5</h6>
											<p class="rating-text">Awesome Product</p>
										</div>
										<div class="col-md-12 p0 description">
											<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Alias, distinctio voluptatum quasi, et sed vero optio nesciunt eveniet iure dignissimos illum pariatur cumque doloremque aspernatur aliquam velit totam explicabo odio.Alias, distinctio voluptatum quasi, et sed vero optio nesciunt eveniet iure dignissimos illum pariatur cumque doloremque aspernatur aliquam velit totam explicabo odio.</p>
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
												<a href="{{ route('review-left') }}" class="author-name">Shopi Monacrk</a>
												<span class="sub-title">Ceo at <a href="https://www.themeim.com">ThemeIM</a></span>
											</div>
										</div>
										<div class="col-md-6 text-right client-rating">
												<div class="rating inline">
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star active-color" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
													<a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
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
					</div>
    			</div>
    			<div class="col-md-12 col-lg-6">
				    <!-- =========================
				        Youtube Video Section
				    ============================== -->
					<div data-video="cBNBnpmyGM0" id="video" class="wow fadeInRight animated" data-wow-delay="0ms">
					  <img class="figure-img img-fluid" src="{{ asset('img/02.jpg') }} alt="Use your own screenshot.">
					</div>
    			</div>
    		</div>
    	</div>
    </section>

    <!-- =========================
        Blog Section
    ============================== -->
    <section id="blog">
    	<div class="container-fluid custom-width">
    		<div class="row">
    			<div class="col-12">
    				<div class="section-title-center text-center">
    					<h2 class="title">Weekly Top News</h2>
    				</div>
    			</div>
    			<div class="col-12 col-md-6 col-lg-6 col-xl-3">
					<figure class="figure blog-box wow fadeInUp animated" data-wow-delay="300ms">
						<img src="{{ asset('img/blog/blog-img-v2-1.jpg') }}" class="figure-img img-fluid" alt="blog-img">
						<figcaption class="figure-caption">
						<div class="mata-info">
							<ul>
								<li>
									<a href="#"><i class="fa fa-thumbs-up" aria-hidden="true"></i> 115</a>
								</li>
								<li>
									<a href="#"><i class="fa fa-commenting" aria-hidden="true"></i> 59</a>
								</li>
								<li>
									<a href="#"><i class="fa fa-share-alt-square" aria-hidden="true"></i> 20</a>
								</li>
							</ul>
						</div>
							<a class="blog-title" href="{{ route('blog-single') }}">
								Money making theme like a galaxy of inovation
							</a>
							<div class="blog-content">
								With precision crafted metal frame design, re fined performance and Windows 10 built in, it’s the smart choice for your business.
							</div>
							<div class="raed-more">
								<a class="btn btn-link" href="{{ route('blog-single') }}">
									READ MORE <i class="fa fa-angle-right" aria-hidden="true"></i>
								</a>
							</div>
						</figcaption>
					</figure>
    			</div>
    			<div class="col-12 col-md-6 col-lg-6 col-xl-3">
					<figure class="figure blog-box wow fadeInUp animated" data-wow-delay="600ms">
						<img src="{{ asset('img/blog/blog-img-v2-2.jpg') }}" class="figure-img img-fluid" alt="blog-img">
						<figcaption class="figure-caption">
						<div class="mata-info">
							<ul>
								<li>
									<a href="#"><i class="fa fa-thumbs-up" aria-hidden="true"></i> 115</a>
								</li>
								<li>
									<a href="#"><i class="fa fa-commenting" aria-hidden="true"></i> 59</a>
								</li>
								<li>
									<a href="#"><i class="fa fa-share-alt-square" aria-hidden="true"></i> 20</a>
								</li>
							</ul>
						</div>
							<a class="blog-title" href="{{ route('blog-single') }}">
								Hawlet - Yoga discount black friday offer
							</a>
							<div class="blog-content">
								With precision crafted metal frame design, re fined performance and Windows 10 built in, it’s the smart choice for your business.
							</div>
							<div class="raed-more">
								<a class="btn btn-link" href="{{ route('blog-single') }}">
									READ MORE <i class="fa fa-angle-right" aria-hidden="true"></i>
								</a>
							</div>
						</figcaption>
					</figure>
    			</div>
    			<div class="col-12 col-md-6 col-lg-6 col-xl-3">
					<figure class="figure blog-box wow fadeInUp animated" data-wow-delay="900ms">
						<img src="{{ asset('img/blog/blog-img-v2-3.jpg') }}" class="figure-img img-fluid" alt="blog-img">
						<figcaption class="figure-caption">
						<div class="mata-info">
							<ul>
								<li>
									<a href="#"><i class="fa fa-thumbs-up" aria-hidden="true"></i> 115</a>
								</li>
								<li>
									<a href="#"><i class="fa fa-commenting" aria-hidden="true"></i> 59</a>
								</li>
								<li>
									<a href="#"><i class="fa fa-share-alt-square" aria-hidden="true"></i> 20</a>
								</li>
							</ul>
						</div>
							<a class="blog-title" href="{{ route('blog-single') }}">
								Galaxy product advance booking time review
							</a>
							<div class="blog-content">
								With precision crafted metal frame design, re fined performance and Windows 10 built in, it’s the smart choice for your business.
							</div>
							<div class="raed-more">
								<a class="btn btn-link" href="{{ route('blog-single') }}">
									READ MORE <i class="fa fa-angle-right" aria-hidden="true"></i>
								</a>
							</div>
						</figcaption>
					</figure>
    			</div>
    			<div class="col-12 col-md-6 col-lg-6 col-xl-3">
					<figure class="figure blog-box wow fadeInUp animated" data-wow-delay="1200ms">
						<img src="{{ asset('img/blog/blog-img-v2-4.jpg') }}" class="figure-img img-fluid" alt="blog-img">
						<figcaption class="figure-caption">
						<div class="mata-info">
							<ul>
								<li>
									<a href="#"><i class="fa fa-thumbs-up" aria-hidden="true"></i> 115</a>
								</li>
								<li>
									<a href="#"><i class="fa fa-commenting" aria-hidden="true"></i> 59</a>
								</li>
								<li>
									<a href="#"><i class="fa fa-share-alt-square" aria-hidden="true"></i> 20</a>
								</li>
							</ul>
						</div>
							<a class="blog-title" href="{{ route('blog-single') }}">
								Product Comparison and Review Theme 
							</a>
							<div class="blog-content">
								With precision crafted metal frame design, re fined performance and Windows 10 built in, it’s the smart choice for your business.
							</div>
							<div class="raed-more">
								<a class="btn btn-link" href="{{ route('blog-single') }}">
									READ MORE <i class="fa fa-angle-right" aria-hidden="true"></i>
								</a>
							</div>
						</figcaption>
					</figure>
    			</div>
    		</div>
    	</div>
    </section>

    <!-- =========================
        Call To Action Section
    ============================== -->
    <section id="call-to-action">
    	<div class="container-fluid custom-width">
    		<div class="row">
    			<div class="col-md-6">
    				<h2 class="call-to-action-message wow bounceInRight animated" data-wow-delay="300ms">The most happy <span class="bold-font">Comparison</span> theme to Build with great <span class="bold-font">Features.</span></h2>
    			</div>
    			<div class="col-md-6 text-right">
    				<div class="call-to-action-buy-now wow bounceInRight animated" data-wow-delay="600ms">
    					<!-- By Theme -->
						<a href="https://themeforest.net/item/mobile-hub-affiliate-website-multivendor-store-and-product-review-html5-template/20880845?ref=themeim" class="btn btn-primary wd-shop-btn">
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
    	<div class="container-fluid custom-width">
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


