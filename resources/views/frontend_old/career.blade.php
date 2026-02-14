@extends('layouts.masterweb')

@section('title', 'MassTV')

@section('content')
<style>
      .hoverbox{
         box-shadow: 0 0px 10px #00000078;
         padding:20px 5px; margin:20px 0;
      }
      .hoverbox img {
         width:100%;
      }
   </style>
        <div class="iq-breadcrumb-one  iq-bg-over iq-over-dark-50" style="background-image: url({!!asset('public/assets/frontend/images/about-us/01.jpg')!!});">  
            <div class="container-fluid"> 
                <div class="row align-items-center">
                    <div class="col-sm-12">
                        <nav aria-label="breadcrumb" class="text-center iq-breadcrumb-two">
                            <h2 class="title">A great workplace combines exceptional colleagues and hard problems.</h2>
                            <br>
                            <button class="btn-hover" >Apply Now</button><br>
                            <ol class="breadcrumb main-bg">
                                <li class="breadcrumb-item"><a href="">Home</a></li> 
                                <li class="breadcrumb-item active">Career</li>
                            </ol>
                        </nav>
                    </div>
                </div> 
            </div>
        </div>

        <!-- Main container -->  
        
      <main id="main" class="site-main">
         <div class="container">
            <div class="row">
               <div class="col-lg-12 col-sm-12">              

                  <div class="row hoverbox">
                     <div class="col-lg-6 " style="float:none;margin:auto;">
                        <h3>Freedom and Responsibility</h3>
                        <br>
                        <p>Our core philosophy is people over process. 
                           Our culture has been instrumental to our success and has helped us attract and retain stunning colleagues,
                            making work here more satisfying.</p>

                     </div>
                     <div class="col-lg-6">
                        <img src="{!!asset('public/assets/frontend/images/career.jpg')!!}">
                        
                     </div>
                  </div>
                  <div class="row hoverbox">
                     <div class="col-lg-6">
                        <img src="{!!asset('public/assets/frontend/images/career.jpg')!!}" >                        
                     </div>
                     <div class="col-lg-6 " style="float:none;margin:auto;">
                        <h3>Streaming entertainment. Global original content. Product personalization.</h3>
                        <br>
                        <p>Our first original series debuted in 2013. Over the following decades, Streaming TV will replace linear, and we hope to keep leading by offering an amazing entertainment experience.
                        </p>
                     </div>
                  </div>

               </div>
            </div>
         </div>   
      </main>

        <!-- Main container end -->
   @endsection