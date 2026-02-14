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

      .img-box{
          min-height:100%;
          background:#fff;
          width:100%;
            margin:10px;
        }

   </style>
        <div class="iq-breadcrumb-one  iq-bg-over iq-over-dark-50" style="background-image: url({!!asset('public/assets/frontend/images/about-us/01.jpg')!!});">  
            <div class="container-fluid"> 
                <div class="row align-items-center">
                    <div class="col-sm-12">
                        <nav aria-label="breadcrumb" class="text-center iq-breadcrumb-two">
                            <h2 class="title">OUR PARTNERS</h2>
                            <br>
                            <ol class="breadcrumb main-bg">
                                <li class="breadcrumb-item"><a href="{{url('/website')}}">Home</a></li> 
                                <li class="breadcrumb-item active">Partner</li>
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

                  <!--<div class="row hoverbox">-->
                  <!--   <div class="col-lg-12 " style="float:none;margin:auto;">-->
                  <!--      <h3>WE WORK WITH THE BEST PARTNERS </h3>-->
                  <!--      <br>-->
                  <!--      <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.-->
                  <!--      </p>-->
                        <!--<button class="btn-hover">Read More</button>                                               -->
                  <!--   </div>                                         -->
                  <!--</div>-->
                  <div class="row ">
                    <div class="col-lg-12 text-center">
                        
                        <h3>OUR PARTNERS </h3>
                        <br>
                    </div>
                    <?php foreach($partners as $val){ ?>
                     <div class="col-lg-3">
                        <div class="img-box">
                           <img src="{{url('images').'/'.$val->image}}" style="width:100%">                      
                       </div>
                    </div>  
                <?php } ?>    
                  </div>
               </div>
            </div>
         </div>   
      </main>

        <!-- Main container end -->
     @endsection