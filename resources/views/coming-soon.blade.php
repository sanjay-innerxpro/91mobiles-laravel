@extends('layouts.app')

@section('content')
<!--[if lt IE 8]>
      <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
    <![endif]-->

    <div class="preloader"></div>


    <section class="coming-soon">
        <div class="container">
            <div class="row">
               <div class="col-xl-12">
                    <div class="coming-soon-logo">
                       <a href="{{ route('home') }}"><img src="{{ asset('img/logo.png') }} alt=""></a>
                    </div>
                    <div class="coming-soon-text">
                        <h1>Hey Folks.</h1>
                        <h3>This Website will Live Soon!</h3>
                    </div>
                    <div class="count-down">
                        <div data-countdown="2019/04/11"></div>
                    </div>
                    <div class="coming-soon-sub">
                        <input type="text" placeholder="Enter your email here...">
                        <button type="button" class="cs-btn">Send</button>
                    </div>
               </div>
            </div>
           
                <div class="col-xl-12">
                    <div class="wb-social-media">
	    			    <a href="#" class="bh"><i class="fa fa-behance"></i></a>
						<a href="#" class="fb"><i class="fa fa-facebook-official"></i></a>
						<a href="#" class="db"><i class="fa fa-dribbble"></i></a>
						<a href="#" class="gp"><i class="fa fa-google-plus"></i></a>
						<a href="#" class="vn"><i class="fa fa-vine"></i></a>
						<a href="#" class="yt"><i class="fa fa-youtube-play"></i></a>
	    			</div>
                </div>
           
        </div>
    </section>
    
   

    

    <!-- =========================
    	Main Loding JS Script
    ============================== -->
    
    
    
    
    
    
    <!--  -->
@endsection

