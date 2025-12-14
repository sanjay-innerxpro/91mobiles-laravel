<!-- Header Top Section -->
<section id="wd-header-top">
	<div class="container">
		<div class="row">
            <div class="col-6 col-sm-6 col-md-4 col-lg-4 col-xl-3">
                <div class="wb-social-media">
                    <a href="#" class="bh"><i class="fa fa-behance"></i></a>
                    <a href="#" class="fb"><i class="fa fa-facebook-official"></i></a>
                    <a href="#" class="db"><i class="fa fa-dribbble"></i></a>
                    <a href="#" class="gp"><i class="fa fa-google-plus"></i></a>
                    <a href="#" class="vn"><i class="fa fa-vine"></i></a>
                    <a href="#" class="yt"><i class="fa fa-youtube-play"></i></a>
                </div>
            </div>
		    <div class="col-sm-12 col-md-4 col-lg-5 col-xl-6 d-none d-md-block">
		    	<div class="offer-text text-center">
		    		<p class="text-uppercase">upto 50% off to all virtual products</p>
		    	</div>
		    </div>
		  <div class="col-6 col-sm-6 col-md-4  col-lg-3 col-xl-3">
		    	<div class="language-and-currency-btn">
					<img src="{{ asset('img/flag-icon.jpg') }}" alt="flag-icon">
					<div class="btn-group" role="group" aria-label="Button group with nested dropdown">
					  <div class="btn-group" role="group">
					    <button id="btnGroupDrop3" type="button" class="btn btn-secondary wd-btn-country dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					      English
					    </button>
					    <div class="dropdown-menu wd-btn-country-list" aria-labelledby="btnGroupDrop3">
					      <a class="dropdown-item" href="#"><img src="{{ asset('img/flag-icon-2.png') }}" alt="flag-icon"> Bangla</a>
					      <a class="dropdown-item" href="#"><img src="{{ asset('img/flag-icon-3.png') }}" alt="flag-icon"> Spanish</a>
					    </div>
					  </div>
					</div>
					<div class="btn-group" role="group" aria-label="Button group with nested dropdown">
					  <div class="btn-group" role="group">
					    <button id="btnGroupDrop4" type="button" class="btn btn-secondary wd-btn-language dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					      Currency
					    </button>
					    <div class="dropdown-menu wd-btn-language-list" aria-labelledby="btnGroupDrop4">
					      <a class="dropdown-item" href="#">&#36; Dollar</a>
					      <a class="dropdown-item" href="#">&#163; Pound</a>
					      <a class="dropdown-item" href="#">&#8364; Euro</a>
					    </div>
					  </div>
					</div>
				</div>
		    </div>
		</div>
	</div>
</section>

<!-- Header Navigation Section -->
<section id="wd-header" class="d-flex align-items-center mob-sticky">
	<div class="container">
		<div class="row">
		    <!-- Mobile Menu -->
		    <div class="order-2 order-sm-1 col-2 col-sm-2 col-md-4 d-block d-lg-none">
                <div class="accordion-wrapper hide-sm-up">
                    <a href="#" class="mobile-open"><i class="fa fa-bars"></i></a>
                    <ul id="mobilemenu" class="accordion">
                        <li><a class="closeme" href="#"><i class="fa fa-times"></i></a></li>
                        <li class="mob-logo"><a href="{{ route('home') }}"><img src="{{ asset('img/logo.png') }}" alt=""></a></li>
                        <li>
                            <div class="link">Home<i class="fa fa-chevron-down"></i></div>
                            <ul class="submenu font-sky">
                                <li><a href="{{ route('home') }}">Home one</a></li>
                                <li><a href="{{ route('home-fullwidth') }}">Home one Fullwidth</a></li>
                                <li><a href="{{ route('home-second') }}">Home two</a></li>
                                <li><a href="{{ route('home-third') }}">Home three</a></li>
                                <li><a href="{{ route('magazine') }}">Home Page Magazine</a></li>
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
                            <div class="link">shop<i class="fa fa-chevron-down"></i></div>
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
                        <li class="out-link"><a href="{{ route('contact') }}">Contact</a></li>
                        <li class="out-link"><a href="{{ route('coupon') }}">Coupon</a></li>
                    </ul>
                </div>
		    </div>
			<div class="order-1 order-sm-2 col-12 col-sm-4 col-md-4 col-lg-2 col-xl-2">
				<div class="blrub-logo">
    				<a href="{{ route('home') }}">
    					<img src="{{ asset('img/logo.png') }}" alt="Logo">
    				</a>
    			</div>
			</div>

			<!-- Search Box -->
			<div class="col-12 order-lg-2 col-md-5 col-lg-6 col-xl-5 d-none d-lg-block">
			    <div class="input-group wd-btn-group header-search-option">
                    <input type="text" class="form-control search-box" placeholder="Search ..." aria-label="Search for...">
                    <span class="input-group-btn">
                        <button class="btn btn-secondary wd-btn-search" type="button">
                            <i class="fa fa-search" aria-hidden="true"></i>
                        </button>
                    </span>
                </div>
			</div>

			<!-- Cart and Account -->
			<div class="order-3 order-sm-3 col-10 col-sm-6 col-lg-4 col-md-4 col-xl-5">
				<div class="acc-header-wraper">
				    <div class="account-section">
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
									<img class="d-flex mr-3" src="{{ asset('img/cart-img-1.jpg') }}" alt="cart-img">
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
									<img class="d-flex mr-3" src="{{ asset('img/cart-img-2.jpg') }}" alt="cart-img">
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
									<img class="d-flex mr-3" src="{{ asset('img/cart-img-1.jpg') }}" alt="cart-img">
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
						  </div>
						</div>
					</div>
			    </div>
			</div>
		</div>
	</div>
</section>


