@extends('layouts.masterweb')

@section('title', 'MassTV')

@section('content')
<?php
  if(session()->has('email')){
  $data = session()->all();
//   $user_id = $data['user_id'];
//   $user_email = $data['email'];
  $user_id = "72";
  $user_email = "vikash27hbk@gmail.com";
 // print_r($user_email);die;
}
?>
      <!-- Slider Start -->
      <section id="home" class="iq-main-slider p-0">
         <div id="home-slider" class="slider m-0 p-0">
             <?php foreach($banner as $val) { ?>
            <div class="slide slick-bg s-bg-1" style="background-image: url(../images/<?php echo $val->banner_image; ?>)">
               <div class="container-fluid position-relative h-100">
                  <div class="slider-inner h-100">
                     <div class="row align-items-center  h-100">
                        <div class="col-xl-6 col-lg-12 col-md-12">
                           <a href="javascript:void(0);">
                              <div class="channel-logo" data-animation-in="fadeInLeft" data-delay-in="0.5">
                                 <img src="{!!asset('public/assets/frontend/images/logo_new.png')!!}" class="c-logo" alt="masstv">
                              </div>
                           </a>
                           <h1 class="slider-text big-title title text-uppercase" data-animation-in="fadeInLeft"
                              data-delay-in="0.6">{{$val->name}}</h1>

                              <div class="d-flex flex-wrap align-items-center fadeInLeft animated" data-animation-in="fadeInLeft" style="opacity: 1;">
                                <div class="slider-ratting d-flex align-items-center mr-4 mt-2 mt-md-3">
                                    <ul class="ratting-start p-0 m-0 list-inline text-primary d-flex align-items-center justify-content-left">
                                       <li>
                                          <i class="fa fa-star" aria-hidden="true"></i>
                                       </li>
                                       <li>
                                          <i class="fa fa-star" aria-hidden="true"></i>
                                       </li>
                                       <li>
                                          <i class="fa fa-star" aria-hidden="true"></i>
                                       </li>
                                       <li>
                                          <i class="fa fa-star" aria-hidden="true"></i>
                                       </li>
                                       <li>
                                          <i class="fa fa-star-half" aria-hidden="true"></i>
                                       </li>
                                    </ul>
                                    <span class="text-white ml-2">4.7</span>
                                    </div>
                                    <div class="d-flex align-items-center mt-2 mt-md-3">
                                       <span class="badge badge-secondary p-2"></span>
                                       <span class="ml-3"></span>
                                    </div>
                            </div>

                           <!-- <div class="d-flex align-items-center" data-animation-in="fadeInUp" data-delay-in="1">
                               
                              <span class="badge badge-secondary p-2">18+</span>
                              <span class="ml-3">2 Seasons</span>
                           </div> -->
                           <p data-animation-in="fadeInUp" data-delay-in="1.2">{{$val->subtitle}}
                           </p>
                           <div class="trending-list" data-wp_object-in="fadeInUp" data-delay-in="1.2">
                            <div class="text-primary title starring">
                                <!--Starring: <span class="text-body">Karen Gilchrist, James Earl Jones</span>-->
                            </div>
                            <div class="text-primary title genres">
                                <!-- Available: <span class="text-body">Mass TV</span> -->
                            </div>
                            <div class="text-primary title tag">
                                Tag: <span class="text-body">{{$val->tags}}</span>
                            </div>
                        </div>
                           <!--<div class="d-flex align-items-center r-mb-23" data-animation-in="fadeInUp" data-delay-in="1.2">-->
                           <!--   <a href="show-details.html" class="btn btn-hover iq-button"><i class="fa fa-play mr-2"-->
                           <!--      aria-hidden="true"></i>Play Now</a>-->
                           <!--   <a href="show-details.html" class="btn btn-link">More details</a>-->
                           <!--</div>-->
                        </div>
                     </div>
                     <?php if(!empty($val['source'])){ ?>
                     <div class="col-xl-5 col-lg-12 col-md-12 trailor-video">
                        <a href="{{url('videos').'/'.$val['source']}}" class="video-open playbtn">
                           <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                              x="0px" y="0px" width="80px" height="80px" viewBox="0 0 213.7 213.7"
                              enable-background="new 0 0 213.7 213.7" xml:space="preserve">
                              <polygon class='triangle' fill="none" stroke-width="7" stroke-linecap="round"
                                 stroke-linejoin="round" stroke-miterlimit="10"
                                 points="73.5,62.5 148.5,105.8 73.5,149.1 " />
                              <circle class='circle' fill="none" stroke-width="7" stroke-linecap="round"
                                 stroke-linejoin="round" stroke-miterlimit="10" cx="106.8" cy="106.8" r="103.3" />
                           </svg>
                           <span class="w-trailor">Watch Trailer</span>
                        </a>
                     </div>
                   <?php } ?>
                  </div>
               </div>
            </div>
            <?php } ?>
           
         </div>
         
      </section>
      <!-- Slider End -->
      <!-- MainContent -->
      <div class="main-content">
         <section id="iq-favorites">
            <div class="container-fluid">
               <div class="row">
                  <div class="col-sm-12 overflow-hidden">
                     <div class="iq-main-header d-flex align-items-center justify-content-between">
                        <h4 class="main-title">New Releases</h4>
                     </div>

                     <div class="favorites-contens">
                        <ul class="favorites-slider list-inline  row p-0 mb-0">
                            <?php foreach($latestvideo as $valss) { ?>
                           <li class="slide-item">
                              
                                 <div class="block-images position-relative">
                                    <div class="img-box">
                                       <img src="{{url('images').'/'.$valss['thumb']}}" class="img-fluid" alt="">
                                    </div>
                                    <div class="block-description">
                                       <h6 class="iq-title"><a href="">{{$valss['title']}}</a></h6>
                                       <div class="movie-time d-flex align-items-center my-2">
                                          <div class="badge badge-secondary p-1 mr-2"></div>
                                          <span class="text-white">{{$valss['duration']}}</span>
                                       </div>
                                        <?php if(session()->has('email')){ ?>
                                       <div class="hover-buttons">
                                          <span class="btn btn-hover iq-button">
                                          <i class="fa fa-play mr-1" aria-hidden="true"></i>
                                           <a href="{{url('/playwebseries/'.$valss['id'])}}" target="_blank">Play Now</a>
                                          </span>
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

                                    <div class="block-social-info">
                                        <ul class="list-inline p-0 m-0 music-play-lists">
                                           <li class="share">
                                              <span><i class="ri-share-fill"></i></span>
                                              <div class="share-box">
                                                 <div class="d-flex align-items-center">
                                                    <a img src="https://masstv.app/images/{{$valss['thumb']}}" class="img-fluid" alt="" href="https://www.facebook.com/sharer?u=https://masstv.app/playwebseries/{{$valss['id']}}" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>
                                                    <a href="http://twitter.com/share?url=https://masstv.app/playwebseries/{{$valss['id']}}&via=watchmasstv&image-src=https://masstv.app/images/{{$valss['thumb']}}&text={{$valss['title']}}" class="twitter-mention-button" data-show-count="false" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>
                                                    <a href="https://masstv.app/playwebseries/{{$valss['id']}}" data-link="https://masstv.app" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>
                                                 </div>
                                              </div>
                                           </li>
                                           <li>
                                             <?php if(session()->has('email')){ ?>
                                             <?php if($valss['is_rated'] == "1"){ ?> 
                                               <span><i class="ri-heart-fill"></i></span>
                                               <span class="count-box">{{$valss['avg_rate'].'/'.$valss['total_user_rated']}}</span>
                                               <?php }else{ ?>
                                                <span><i class="ri-heart-fill" data-toggle="modal" data-target="#myModal"></i></span>
                                               <span class="count-box">{{$valss['avg_rate'].'/'.$valss['total_user_rated']}}</span>
                                             <?php } }else{ ?>
                                                 <span><i class="ri-heart-fill"></i></span>
                                               <span class="count-box"></span>
                                             <?php } ?>
                                            </li>
                                         
                         
                                        </ul>
                                     </div>
                                 </div>
                              </a>
                           </li>
                           <?php } ?>
                    
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <section id="iq-favorites">
            <div class="container-fluid">
               <div class="row">
                  <div class="col-sm-12 overflow-hidden">
                     <div class="iq-main-header d-flex align-items-center justify-content-between">
                        <h4 class="main-title">What's Your Mass?</h4>
                        <a class="iq-view-all" href="{{url('/moviecategories/whatsyourmass')}}">View All</a>                   
                     </div>

                     <div class="favorites-contens">
                        <ul class="favorites-slider list-inline  row p-0 mb-0">
                            <?php foreach($massvideo as $vals) { ?>
                           <li class="slide-item">
                              
                                 <div class="block-images position-relative">
                                    <div class="img-box">
                                       <img src="{{url('images').'/'.$vals['thumb']}}" class="img-fluid" alt="">
                                    </div>
                                    <div class="block-description">
                                       <h6 class="iq-title"><a href="">{{$vals['title']}}</a></h6>
                                       <div class="movie-time d-flex align-items-center my-2">
                                          <div class="badge badge-secondary p-1 mr-2"></div>
                                          <span class="text-white">{{$vals['duration']}}</span>
                                       </div>
                                        <?php if(session()->has('email')){ ?>
                                       <div class="hover-buttons">
                                          <span class="btn btn-hover iq-button">
                                          <i class="fa fa-play mr-1" aria-hidden="true"></i>
                                           <a href="{{url('/playwebseries/'.$vals['id'])}}" target="_blank">Play Now</a>
                                          </span>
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

                                    <div class="block-social-info">
                                        <ul class="list-inline p-0 m-0 music-play-lists">
                                           <li class="share">
                                              <span><i class="ri-share-fill"></i></span>
                                              <div class="share-box">
                                                 <div class="d-flex align-items-center">
                                                    <a img src="https://masstv.app/images/{{$vals['thumb']}}" class="img-fluid" alt="" href="https://www.facebook.com/sharer?u=https://masstv.app/playwebseries/{{$vals['id']}}" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>
                                                    <a href="http://twitter.com/share?url=https://masstv.app/playwebseries/{{$vals['id']}}&via=watchmasstv&image-src=https://masstv.app/images/{{$vals['thumb']}}&text={{$vals['title']}}" class="twitter-mention-button" data-show-count="false" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>
                                                    <a href="https://masstv.app/playwebseries/{{$vals['id']}}" data-link="https://masstv.app" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>
                                                 </div>
                                              </div>
                                           </li>
                                           <li>
                                             <?php if(session()->has('email')){ ?>
                                             <?php if($vals['is_rated'] == "1"){ ?> 
                                               <span><i class="ri-heart-fill"></i></span>
                                               <span class="count-box">{{$vals['avg_rate'].'/'.$vals['total_user_rated']}}</span>
                                               <?php }else{ ?>
                                                <span><i class="ri-heart-fill" data-toggle="modal" data-target="#myModal"></i></span>
                                               <span class="count-box">{{$vals['avg_rate'].'/'.$vals['total_user_rated']}}</span>
                                             <?php } }else{ ?>
                                                 <span><i class="ri-heart-fill"></i></span>
                                               <span class="count-box"></span>
                                             <?php } ?>
                                            </li>
                                          <li>
                                             <span>
                                               <?php if($vals['is_watch_later'] == "1"){ ?> 
                                               <!--  <a onclick="addToWatchList(<?php //echo $vals['id']; ?>,'whatsyourmass')"><i class="ri-add-line"></i></a> -->
                                             <?php }else{ ?>
                                                <a onclick="addToWatchList(<?php echo $vals['id']; ?>,'whatsyourmass')"><i class="ri-add-line"></i></a> 
                                             <?php } ?>
                                             </span>
                                          </li>
                         
                                        </ul>
                                     </div>
                                 </div>
                              </a>
                           </li>
                           <?php } ?>
                    
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <section id="iq-favorites">
            <div class="container-fluid">
               <div class="row">
                  <div class="col-sm-12 overflow-hidden">
                     <div class="iq-main-header d-flex align-items-center justify-content-between">
                        <h4 class="main-title">Originals</h4>
                        <a class="iq-view-all" href="{{url('/moviecategories/originals')}}">View All</a>                   
                     </div>
                     <div class="favorites-contens">
                        <ul class="favorites-slider list-inline  row p-0 mb-0">
                            <?php foreach($originals as $val) { ?>
                           <li class="slide-item">
                              
                                 <div class="block-images position-relative">
                                    <div class="img-box">
                                       <img src="{{url('images').'/'.$val['thumb']}}" class="img-fluid" alt="">
                                    </div>
                                    <div class="block-description">
                                       <h6 class="iq-title"><a href="movie-details.html">{{$val['title']}}</a></h6>
                                       <div class="movie-time d-flex align-items-center my-2">
                                          <div class="badge badge-secondary p-1 mr-2"></div>
                                          <span class="text-white">{{$val['duration']}}</span>
                                       </div>
                                        <?php if(session()->has('email')){ ?>
                                       <div class="hover-buttons">
                                          <span class="btn btn-hover iq-button">
                                          <i class="fa fa-play mr-1" aria-hidden="true"></i>
                                           <a href="{{url('/playoriginals/'.$val['id'])}}" target="_blank">Play Now</a>
                                          </span>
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

                                    <div class="block-social-info">
                                        <ul class="list-inline p-0 m-0 music-play-lists">
                                           <li class="share">
                                              <span><i class="ri-share-fill"></i></span>
                                              <div class="share-box">
                                                 <div class="d-flex align-items-center">
                                                    <a img src="https://masstv.app/images/{{$val['thumb']}}" class="img-fluid" alt="" href="https://www.facebook.com/sharer?u=https://masstv.app/playoriginals/{{$val['id']}}" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>
                                                    <a href="http://twitter.com/share?url=https://masstv.app/playoriginals/{{$val['id']}}&via=watchmasstv&image-src=https://masstv.app/images/{{$val['thumb']}}&text={{$val['title']}}" class="twitter-mention-button" data-show-count="false" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>
                                                    <a href="https://masstv.app/playoriginals/{{$val['id']}}" data-link="https://masstv.app" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>
                                                 </div>
                                              </div>
                                           </li>
                                           <li>
                                              <?php if(session()->has('email')){ ?>
                                              <?php if($val['is_rated'] == "1"){ ?> 
                                               <span><i class="ri-heart-fill"></i></span>
                                               <span class="count-box">{{$val['avg_rate'].'/'.$val['total_user_rated']}}</span>
                                               <?php }else{ ?>
                                                <span><i class="ri-heart-fill" data-toggle="modal" data-target="#myModal"></i></span>
                                               <span class="count-box">{{$val['avg_rate'].'/'.$val['total_user_rated']}}</span>
                                             <?php } }else{ ?>
                                                 <span><i class="ri-heart-fill"></i></span>
                                               <span class="count-box"></span>
                                             <?php } ?>
                                            </li>
                                          <li>
                                             <span>
                                                <?php if(session()->has('email')){ ?>
                                                 <?php if($val['is_watch_later'] == "1"){ ?> 
                                                <!-- <a onclick="addToWatchList(<?php //echo $val['id']; ?>,'original')"><i class="ri-add-line"></i></a> -->
                                                <?php }else{ ?>
                                                  <a onclick="addToWatchList(<?php echo $val['id']; ?>,'original')"><i class="ri-add-line"></i></a>
                                                <?php } }else{ ?>
                                                   <a onclick="validateSignIn()"><i class="ri-add-line"></i></a>

                                                  <?php } ?> 
                                             </span>
                                          </li>
                         
                                        </ul>
                                     </div>
                                 </div>
                              </a>
                           </li>
                           <?php } ?>
                           
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <section id="iq-upcoming-movie">
            <div class="container-fluid">
               <div class="row">
                  <div class="col-sm-12 overflow-hidden">
                     <div class="iq-main-header d-flex align-items-center justify-content-between">                        
                        <h4 class="main-title">On Demand Movies</h4>
                        <a class="iq-view-all" href="{{url('/moviecategories/videoondemand')}}">View All</a>
                     </div>
                     <div class="upcoming-contens">
                        <ul class="favorites-slider list-inline row p-0 mb-0">
                            <?php
                            foreach($ondemand as $videos){
                            ?>
                           <li class="slide-item">
                              
                                 <div class="block-images position-relative">
                                    <div class="img-box">
                                       <img src="{{url('images').'/'.$videos['thumb']}}" class="img-fluid" alt="">
                                    </div>
                                    <div class="block-description">
                                       <h6 class="iq-title"><a href="movie-details.html">{{$videos['title']}}</a></h6>
                                       <div class="movie-time d-flex align-items-center my-2">
                                          <div class="badge badge-secondary p-1 mr-2"></div>
                                           <?php 
                                             $endtime = strtotime($videos['duration']);
                                             $start = strtotime($videos['schedule_time']);
                                             $video_duration = $endtime - $start;
                                          ?>
                                          <span class="text-white">{{date("H:i:s", $video_duration)}}</span>
                                       </div>
                                       <?php if(session()->has('email')){ ?>
                                       <div class="hover-buttons">
                                          <span class="btn btn-hover iq-button"><i class="fa fa-play mr-1" aria-hidden="true"></i>
                                          <a href="{{url('/playvideo/'.$videos['id'])}}" target="_blank">Play Now</a>
                                          </span>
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
                                    <div class="block-social-info">
                                       <ul class="list-inline p-0 m-0 music-play-lists">
                                          <li class="share">
                                              <span><i class="ri-share-fill"></i></span>
                                              <div class="share-box">
                                                 <div class="d-flex align-items-center">
                                                     <a img src="https://masstv.app/images/{{$videos['thumb']}}" class="img-fluid" alt="" href="https://www.facebook.com/sharer?u=https://masstv.app/playvideo/{{$videos['id']}}" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>
                                                    <a href="http://twitter.com/share?url=https://masstv.app/playvideo/{{$videos['id']}}&via=watchmasstv&image-src=https://masstv.app/images/{{$videos['thumb']}}&text={{$videos['title']}}" class="twitter-mention-button" data-show-count="false" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>
                                                    <a href="https://masstv.app/playvideo/{{$videos['id']}}" data-link="https://masstv.app/" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>
                                                 </div>
                                              </div>
                                           </li>
                                          <li>
                                              <?php if(session()->has('email')){ ?>
                                             <?php if($val['is_rated'] == "1"){ ?> 
                                               <span><i class="ri-heart-fill"></i></span>
                                               <span class="count-box">{{$val['avg_rate'].'/'.$val['total_user_rated']}}</span>
                                               <?php }else{ ?>
                                                <span><i class="ri-heart-fill" data-toggle="modal" data-target="#myModal"></i></span>
                                               <span class="count-box">{{$val['avg_rate'].'/'.$val['total_user_rated']}}</span>
                                             <?php } }else{ ?>
                                                 <span><i class="ri-heart-fill"></i></span>
                                               <span class="count-box"></span>
                                             <?php } ?>
                                     </li>
                                          <li>
                                             <span>
                                                <?php if(session()->has('email')){ ?>
                                                 <?php if($val['is_watch_later'] == "1"){ ?> 
                                                <!-- <a onclick="addToWatchList(<?php //echo $videos['id']; ?>,'ondemand')"><i class="ri-add-line"></i></a> -->
                                                <?php }else{ ?>
                                                  <a onclick="addToWatchList(<?php echo $videos['id']; ?>,'ondemand')"><i class="ri-add-line"></i></a>
                                                <?php } }else{ ?>
                                                   <a onclick="validateSignIn()"><i class="ri-add-line"></i></a>

                                                  <?php } ?> 
                                             </span>
                                          </li>
                                       </ul>
                                    </div>
                                 </div>
                             
                           </li>
                           <?php } ?>
                          
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
         </section>
        
         <section id="iq-suggestede" class="s-margin">
            <div class="container-fluid">
               <div class="row">
                  <div class="col-sm-12 overflow-hidden">
                     <div class="iq-main-header d-flex align-items-center justify-content-between">                       
                        <h4 class="main-title">Web Series</h4>
                        <a class="iq-view-all" href="{{url('/moviecategories/webseries')}}">View All</a>                     
                     </div>
                     <div class="suggestede-contens">
                        <ul class="list-inline favorites-slider row p-0 mb-0">
                            <?php foreach($webseries as $value) { ?>
                           <li class="slide-item">
                              
                                 <div class="block-images position-relative">
                                    <div class="img-box">
                                       <img src="{{url('images').'/'.$value['thumb']}}" class="img-fluid" alt="">
                                    </div>
                                    <div class="block-description">
                                       <h6 class="iq-title"><a href="movie-details.html">{{$value['title']}}</a></h6>
                                       <div class="movie-time d-flex align-items-center my-2">
                                          <div class="badge badge-secondary p-1 mr-2"></div>
                                          <span class="text-white">{{$value['duration']}}</span>
                                       </div>
                                       <?php if(session()->has('email')){ ?>
                                       <div class="hover-buttons">
                                          <span class="btn btn-hover iq-button"><i class="fa fa-play mr-1" aria-hidden="true"></i>
                                          <a href="{{url('/playwebseries/'.$value['id'])}}" target="_blank">Play Now</a></span>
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
                                    <div class="block-social-info">
                                       <ul class="list-inline p-0 m-0 music-play-lists">
                                          <li class="share">
                                              <span><i class="ri-share-fill"></i></span>
                                              <div class="share-box">
                                                 <div class="d-flex align-items-center">
                                                    <a img src="https://masstv.app/images/{{$value['thumb']}}" class="img-fluid" alt="" href="https://www.facebook.com/sharer?u=https://masstv.app/playwebseries/{{$value['id']}}" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>
                                                    <a href="http://twitter.com/share?url=https://masstv.app/playwebseries/{{$value['id']}}&via=watchmasstv&image-src=https://masstv.app/images/{{$value['thumb']}}&text={{$value['title']}}" class="twitter-mention-button" data-show-count="false" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>
                                                    <a href="https://masstv.app/playwebseries/{{$value['id']}}" data-link="https://masstv.app/" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>
                                                 </div>
                                              </div>
                                           </li>
                                          <li>
                                             <?php if(session()->has('email')){ ?>
                                            <?php if($value['is_rated'] == "1"){ ?> 
                                               <span><i class="ri-heart-fill"></i></span>
                                               <span class="count-box">{{$value['avg_rate'].'/'.$value['total_user_rated']}}</span>
                                               <?php }else{ ?>
                                                <span><i class="ri-heart-fill" data-toggle="modal" data-target="#myModal"></i></span>
                                               <span class="count-box">{{$value['avg_rate'].'/'.$value['total_user_rated']}}</span>
                                             <?php } }else{ ?>
                                                 <span><i class="ri-heart-fill"></i></span>
                                               <span class="count-box"></span>
                                             <?php } ?>
                                     </li>
                                          <li>
                                             <span>
                                               <?php if(session()->has('email')){ ?>
                                                 <?php if($value['is_watch_later'] == "1"){ ?> 
                                                <!--  <a onclick="addToWatchList(<?php //echo $value['id']; ?>,'webseries')"><i class="ri-add-line"></i></a> -->
                                                <?php }else{ ?>
                                                   <a onclick="addToWatchList(<?php echo $value['id']; ?>,'webseries')"><i class="ri-add-line"></i></a>
                                                  <?php } }else{ ?>
                                                   <a onclick="validateSignIn()"><i class="ri-add-line"></i></a>

                                                  <?php } ?> 
                                             </span>
                                          </li>
                                       </ul>
                                    </div>
                                 </div>
                              
                           </li>
                           <?php } ?>
                          
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
         </section>
        

         <section id="iq-tvthrillers" class="s-margin">
            <div class="container-fluid">
               <div class="row">
                  <div class="col-sm-12 overflow-hidden">
                     <div class="iq-main-header d-flex align-items-center justify-content-between">                        
                        <h4 class="main-title">Sponsors</h4>
                       <!--  <a class="iq-view-all" href="movie-category.html">View All</a> -->                        
                     </div>
                     <div class="tvthrillers-contens">
                        <ul class="favorites-slider list-inline row p-0 mb-0">
                           <?php foreach($promotionbanner as $values) { ?>
                           <li class="slide-item">
                              
                                 <div class="block-images position-relative">
                                    <div class="img-box">
                                       <img src="{{url('images').'/'.$values['banner_image']}}" class="img-fluid" alt="">
                                    </div>
                                    <div class="block-description">
                                       <h6 class="iq-title"><a href="show-details.html">{{$values->name}}</a></h6>
                                       <div class="movie-time d-flex align-items-center my-2">
                                          <div class="badge badge-secondary p-1 mr-2"></div>
                                          <span class="text-white"></span>
                                       </div>
                                       <div class="hover-buttons">
                                          <span class="btn btn-hover iq-button"><i class="fa fa-play mr-1" aria-hidden="true"></i>
                                         <a href="{{$values['website_url']}}" target="_blank"> View More</a></span>
                                       </div>
                                    </div>
                                    <div class="block-social-info">
                                       <ul class="list-inline p-0 m-0 music-play-lists">
                                          <li class="share">
                                              <span><i class="ri-share-fill"></i></span>
                                              <div class="share-box">
                                                 <div class="d-flex align-items-center">
                                                    <!--  <a img src="https://masstv.app/images/{{$values['thumb']}}" class="img-fluid" alt="" href="https://www.facebook.com/sharer?u=https://masstv.app/playwebseries/{{$values['id']}}" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>
                                                    <a href="http://twitter.com/share?url=https://masstv.app/playwebseries/{{$value['id']}}&via=watchmasstv&image-src=https://masstv.app/images/{{$value['thumb']}}&text={{$value['title']}}" class="twitter-mention-button" data-show-count="false" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a> -->
                                                    <a href="{{$values['website_url']}}" data-link="https://masstv.app/" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>
                                                 </div>
                                              </div>
                                           </li>
                                          <!--  <li><span><i class="ri-heart-fill"></i></span>
                                        <span class="count-box"></span></li>
                                          <li><span><i class="ri-add-line"></i></span></li> -->
                                       </ul>
                                    </div>
                                 </div>
                             
                           </li>
                          <?php } ?>
                           
                             
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
         </section>
      </div>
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
                                   window.location = "https://masstv.app";
                               }, 1000);
                           });

                           }
                        }
                      });

            }
        </script>
    @endsection
  