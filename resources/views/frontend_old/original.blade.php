@extends('layouts.masterweb')

@section('title', 'MassTV')

@section('content')

        <div class="iq-breadcrumb-one  iq-bg-over iq-over-dark-50" style="background-image: url({!!asset('public/assets/frontend/images/banner-movie.jpg')!!});background-position:top;">  
            <div class="container-fluid"> 
                <div class="row align-items-center">
                    <div class="col-sm-12">
                        <nav aria-label="breadcrumb" class="text-center iq-breadcrumb-two">
                            <h2 class="title">Mass TV Originals</h2>
                            <br>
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

                <div class="row ">
                    <div class="col-lg-12 ">
                        <div class="row">
                            <div class="col-sm-8">
                                <h3>Originals</h3>
                                <br>
                            </div>
                            <!--<div class="col-sm-4">                          -->
                            <!--    <div class="catg">-->
                            <!--        <form>-->
                            <!--            <select>-->
                            <!--                <option>Select Category</option>-->
                            <!--                <option>Action</option>-->
                            <!--                <option>Romance</option>-->
                            <!--                <option>Thriller</option>-->
                            <!--                <option>Family</option>-->
                            <!--                <option>Drama</option>-->
                            <!--            </select>-->
                            <!--        </form>-->
                            <!--    </div>-->
                            <!--</div>-->
                        </div>
                        
                    </div>
                    
                    <ul style="display:flex;list-style:none;margin:0;padding:0;">
                    <?php foreach($videos as $val) { ?>
                    <div style="width:25%">
                        <li class="slide-item" >
                           
                        <div class="block-images position-relative">
                        <div class="img-box">
                           <img src="{{url('images').'/'.$val['thumb']}}" style="width:100%;object-fit:cover"> 
                           <div class="block-description">
                               <h6 class="iq-title"><a href="movie-details.html">{{$val['title']}}</a></h6>
                               <div class="movie-time d-flex align-items-center my-2">
                                  <div class="badge badge-secondary p-1 mr-2"></div>
                                  <span class="text-white">{{$val['duration']}}</span>
                               </div>
                                <?php if(session()->has('email')){ ?>
                                   <div class="hover-buttons">
                                      <span class="btn btn-hover iq-button"><i class="fa fa-play mr-1" aria-hidden="true"></i>
                                      <a href="{{url('/playoriginals/'.$val['id'])}}" target="_blank">Play Now</a></span>
                                   </div>
                                    <?php }else{ ?>
                                      <div class="hover-buttons">
                                      <span class="btn btn-hover iq-button">
                                      <i class="fa fa-play mr-1" aria-hidden="true"></i>
                                        <a href="javascript:void(0)" onclick="validateSignIn()">Play Now</a>
                                      </span>
                                   </div>
                                 <?php } ?>  
                            </div>
                       </div>
                       <div class="block-social-info">
                        <ul class="list-inline p-0 m-0 music-play-lists">
                           <li class="share ">
                              <span><i class="ri-share-fill"></i></span>
                              <div class="share-box ">
                                 <div class="d-flex align-items-center">
                                    <a href="https://www.facebook.com/sharer?u=https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>
                                    <a href="https://twitter.com/intent/tweet?text=Currentlyreading" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>
                                    <a href="#" data-link="https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>
                                 </div>
                              </div>
                           </li>
                           <li>
                               <span><i class="ri-heart-fill"></i></span>
                               <span class="count-box">{{$val['avg_rate'].'/'.$val['total_user_rated']}}</span>
                            </li>
                          <li>
                            <span>
                              
                              <?php if($val['is_watch_later'] == "1"){ ?> 
                                <!-- <a onclick="addToWatchList(<?php //echo $val['id']; ?>,'original')"><i class="ri-add-line"></i></a> -->
                                <?php }else{ ?>
                                  <a onclick="addToWatchList(<?php echo $val['id']; ?>,'original')"><i class="ri-add-line"></i></a>
                                <?php } ?>
                            </span>
                          </li>
         
                        </ul>
                     </div>
                       </div>     
                            </li>
                    </div>
                   <?php } ?>  
                        </ul>          
               </div>
            </div>
         </div>   
      </main>

        <!-- Main container end -->
        <script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
        <script type="text/javascript">
           function validateSignIn(){
             setTimeout(function() {
                swal({
                    title: "OOPS!",
                    text: "Please Login To Enjoy MassTV Services!",
                    type: "warning",
                    confirmButtonText: "Ok"
                }, function() {
                    //window.location = "https://masstv.app";
                }, 1000);
            });
           }
        </script>
         <script>
            function addToWatchList(id,video_type){
                var video_id = id;
                var type = video_type;
                //alert(type);
                  $.ajax({
                        type: "POST",
                        url: "{{url('/addtowatchlist')}}",
                        data:{"_token": "{{ csrf_token() }}","video_id":video_id, "type":type},
                        success: function(response){
                           if(response == 2){
                              setTimeout(function() {
                               swal({
                                   title: "OOPS!",
                                   text: "Please Login To Enjoy MassTV Services!",
                                   type: "warning",
                                   confirmButtonText: "Ok"
                               }, function() {
                                   //window.location = "https://masstv.app";
                               }, 1000);
                           });

                           }else{
                              setTimeout(function() {
                               swal({
                                   title: "CONGRATULATIONS!",
                                   text: "Video added to watch list successfully!",
                                   type: "success",
                                   confirmButtonText: "Ok"
                               }, function() {
                                   //window.location = "https://masstv.app";
                               }, 1000);
                           });

                           }
                        }
                      });

            }
        </script>
    @endsection