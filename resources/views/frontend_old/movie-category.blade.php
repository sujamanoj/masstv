@extends('layouts.masterweb')

@section('title', 'MassTV')

@section('content')
<?php
  if(session()->has('email')){
  $data = session()->all();
  $user_email = $data['email'];
 // print_r($user_email);die;
}
?>
   <!-- Slider Start -->
   <section class="iq-main-slider p-0">
      <div id="tvshows-slider">
          <?php foreach($videos as $val) { ?>
         <div>
            <a href="movie-details.html">
               <div class="shows-img">
                  <img src="{{url('images').'/'.$val->thumb}}" class="w-100" alt="">
                  <div class="shows-content">
                     <h4 class="text-white mb-1">{{$val->title}}</h4>
                     <div class="movie-time d-flex align-items-center">
                        <div class="badge badge-secondary p-1 mr-2"></div>
                        <span class="text-white">{{$val->duration}}</span>
                     </div>
                  </div>
               </div>
            </a>
         </div>
         <?php } ?>
         <!--<div>-->
         <!--   <a href="movie-details.html">-->
         <!--      <div class="shows-img">-->
         <!--         <img src="images/movie-banner/2.jpg" class="w-100" alt="">-->
         <!--         <div class="shows-content">-->
         <!--            <h4 class="text-white mb-1">Jumbo Queen</h4>-->
         <!--            <div class="movie-time d-flex align-items-center">-->
         <!--               <div class="badge badge-secondary p-1 mr-2">9+</div>-->
         <!--               <span class="text-white">2h 40m</span>-->
         <!--            </div>-->
         <!--         </div>-->
         <!--      </div>-->
         <!--   </a>-->
         <!--</div>-->
         <!--<div>-->
         <!--   <a href="movie-details.html">-->
         <!--      <div class="shows-img">-->
         <!--         <img src="images/movie-banner/3.jpg" class="w-100" alt="">-->
         <!--         <div class="shows-content">-->
         <!--            <h4 class="text-white mb-1">The Lost Journey</h4>-->
         <!--            <div class="movie-time d-flex align-items-center">-->
         <!--               <div class="badge badge-secondary p-1 mr-2">20+</div>-->
         <!--               <span class="text-white">2h 15m</span>-->
         <!--            </div>-->
         <!--         </div>-->
         <!--      </div>-->
         <!--   </a>-->
         <!--</div>         -->
      </div>
      <!--<div class="dropdown genres-box">-->
      <!--   <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown"-->
      <!--      aria-haspopup="true" aria-expanded="false">-->
      <!--      Genres-->
      <!--   </button>-->
      <!--   <div class="dropdown-menu three-column" aria-labelledby="dropdownMenuButton">-->
      <!--      <a class="dropdown-item" href="#">Hindi</a>-->
      <!--      <a class="dropdown-item" href="#">Tamil</a>-->
      <!--      <a class="dropdown-item" href="#">Punjabi</a>-->
      <!--      <a class="dropdown-item" href="#">English</a>-->
      <!--      <a class="dropdown-item" href="#">Comedies</a>-->
      <!--      <a class="dropdown-item" href="#">Action</a>-->
      <!--      <a class="dropdown-item" href="#">Romance</a>-->
      <!--      <a class="dropdown-item" href="#">Dramas</a>-->
      <!--      <a class="dropdown-item" href="#">Bollywood</a>-->
      <!--      <a class="dropdown-item" href="#">Hollywood</a>-->
      <!--      <a class="dropdown-item" href="#">Children & Family</a>-->
      <!--      <a class="dropdown-item" href="#">Award-Winning</a>-->
      <!--   </div>-->
      <!--</div>-->
   </section>
   <!-- Slider End -->
   <!-- MainContent -->
   <div class="main-content">
      <section id="iq-favorites">
         <div class="container-fluid">
            <div class="row">
               <div class="col-sm-12 overflow-hidden">
                  <div class="iq-main-header d-flex align-items-center justify-content-between">
                     <h4 class="main-title">{{$title}}</h4>
                  </div>
                  <div class="favorites-contens">
                     <ul class="favorites-slider list-inline  row p-0 mb-0">
                         <?php foreach($videosdetails as $value) { ?>
                        <li class="slide-item">
                              <div class="block-images position-relative">
                                 <div class="img-box">
                                    <img src="{{url('images').'/'.$value['thumb']}}" class="img-fluid" alt="">
                                 </div>
                                 <div class="block-description">
                                    <h6 class="iq-title"><a href="javascript:void(0)">{{$value['title']}}</a></h6>
                                    <div class="movie-time d-flex align-items-center my-2">
                                       <div class="badge badge-secondary p-1 mr-2"></div>
                                       <span class="text-white"></span>
                                    </div>
                                    <div class="hover-buttons">
                                       <span class="btn btn-hover"><i class="fa fa-play mr-1" aria-hidden="true"></i>
                                        <?php if(session()->has('email')){ ?>
                                       <?php if($title == "Video On Demand"){ ?>
                                          <a href="{{url('/playvideo/'.$value['id'])}}" target="_blank">Play Now</a>
                                          <?php }elseif($title == "Web Series"){ ?>
                                          <a href="{{url('/playwebseries/'.$value['id'])}}" target="_blank">Play Now</a>
                                          <?php }else{ ?>
                                          <a href="{{url('/playoriginals/'.$value['id'])}}" target="_blank">Play Now</a>
                                          <?php } ?>
                                    <?php }else{ ?>
                                        <?php if($title == "Video On Demand"){ ?>
                                          <a href="javascript:void(0)" onclick="validateSignIn()">Play Now</a>
                                          <?php }elseif($title == "Web Series"){ ?>
                                          <a href="javascript:void(0)" onclick="validateSignIn()">Play Now</a>
                                          <?php }else{ ?>
                                          <a href="javascript:void(0)" onclick="validateSignIn()">Play Now</a>
                                          <?php } ?>
                                       
                                    <?php } ?>     
                                      
                                       </span>
                                    </div>
                                 </div>
                                 <div class="block-social-info">
                                    <ul class="list-inline p-0 m-0 music-play-lists">
                                       <li class="share">
                                          <span><i class="ri-share-fill"></i></span>
                                          <div class="share-box">
                                             <div class="d-flex align-items-center">
                                                <a href="https://www.facebook.com/sharer?u=https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>
                                                <a href="https://twitter.com/intent/tweet?text=Currentlyreading" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>
                                                <a href="#" data-link="https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>
                                             </div>
                                          </div>
                                       </li>
                                       <li>
                                           <span><i class="ri-heart-fill"></i></span>
                                           <span class="count-box">{{$value['avg_rate'].'/'.$value['total_user_rated']}}</span>
                                        </li>
                                      <li>
                                       <span>
                                          
                                          <?php if($value['is_watch_later'] == "1"){ ?> 
                                            <!-- <a onclick="addToWatchList(<?php //echo $value['id']; ?>,'video')"><i class="ri-add-line"></i></a> -->
                                            <?php }else{ ?>
                                              <a onclick="addToWatchList(<?php echo $value['id']; ?>,'video')"><i class="ri-add-line"></i></a>
                                            <?php } ?>
                                       </span>
                                    </li>
                     
                                    </ul>
                                 </div>
                              </div>
                        </li>
                        <?php } ?>
                        <!--<li class="slide-item">-->
                        <!--      <div class="block-images position-relative">-->
                        <!--         <div class="img-box">-->
                        <!--            <img src="images/upcoming/02.jpg" class="img-fluid" alt="">-->
                        <!--         </div>-->
                        <!--         <div class="block-description">-->
                        <!--            <h6 class="iq-title"><a href="show-details.html">Last Night</a></h6>-->
                        <!--            <div class="movie-time d-flex align-items-center my-2">-->
                        <!--               <div class="badge badge-secondary p-1 mr-2">22+</div>-->
                        <!--               <span class="text-white">2h 15m</span>-->
                        <!--            </div>-->
                        <!--            <div class="hover-buttons">-->
                        <!--               <span class="btn btn-hover">-->
                        <!--                  <i class="fa fa-play mr-1" aria-hidden="true"></i>-->
                        <!--                  Play Now-->
                        <!--               </span>-->
                        <!--            </div>-->
                        <!--         </div>-->
                        <!--         <div class="block-social-info">-->
                        <!--            <ul class="list-inline p-0 m-0 music-play-lists">-->
                        <!--                   <li class="share">-->
                        <!--                      <span><i class="ri-share-fill"></i></span>-->
                        <!--                      <div class="share-box">-->
                        <!--                         <div class="d-flex align-items-center">-->
                        <!--                            <a href="https://www.facebook.com/sharer?u=https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>-->
                        <!--                            <a href="https://twitter.com/intent/tweet?text=Currentlyreading" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>-->
                        <!--                            <a href="#" data-link="https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>-->
                        <!--                         </div>-->
                        <!--                      </div>-->
                        <!--                   </li>-->
                        <!--                   <li>-->
                        <!--                       <span><i class="ri-heart-fill"></i></span>-->
                        <!--                       <span class="count-box">19+</span>-->
                        <!--                    </li>-->
                        <!--                  <li><span><i class="ri-add-line"></i></span></li>-->
                         
                        <!--                </ul>-->
                        <!--         </div>-->
                        <!--      </div>-->
                        <!--</li>-->
                        <!--<li class="slide-item">-->
                        <!--      <div class="block-images position-relative">-->
                        <!--         <div class="img-box">-->
                        <!--            <img src="images/upcoming/03.jpg" class="img-fluid" alt="">-->
                        <!--         </div>-->
                        <!--         <div class="block-description">-->
                        <!--            <h6 class="iq-title"><a href="show-details.html">1980</a></h6>-->
                        <!--            <div class="movie-time d-flex align-items-center my-2">-->
                        <!--               <div class="badge badge-secondary p-1 mr-2">25+</div>-->
                        <!--               <span class="text-white">3h</span>-->
                        <!--            </div>-->
                        <!--            <div class="hover-buttons">-->
                        <!--               <span class="btn btn-hover">-->
                        <!--                  <i class="fa fa-play mr-1" aria-hidden="true"></i>-->
                        <!--                  Play Now-->
                        <!--               </span>-->
                        <!--            </div>-->
                        <!--         </div>-->
                        <!--         <div class="block-social-info">-->
                        <!--            <ul class="list-inline p-0 m-0 music-play-lists">-->
                        <!--                   <li class="share">-->
                        <!--                      <span><i class="ri-share-fill"></i></span>-->
                        <!--                      <div class="share-box">-->
                        <!--                         <div class="d-flex align-items-center">-->
                        <!--                            <a href="https://www.facebook.com/sharer?u=https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>-->
                        <!--                            <a href="https://twitter.com/intent/tweet?text=Currentlyreading" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>-->
                        <!--                            <a href="#" data-link="https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>-->
                        <!--                         </div>-->
                        <!--                      </div>-->
                        <!--                   </li>-->
                        <!--                   <li>-->
                        <!--                       <span><i class="ri-heart-fill"></i></span>-->
                        <!--                       <span class="count-box">19+</span>-->
                        <!--                    </li>-->
                        <!--                  <li><span><i class="ri-add-line"></i></span></li>-->
                         
                        <!--                </ul>-->
                        <!--         </div>-->
                        <!--      </div>-->
                        <!--</li>-->
                        <!--<li class="slide-item">-->
                        <!--      <div class="block-images position-relative">-->
                        <!--         <div class="img-box">-->
                        <!--            <img src="images/upcoming/04.jpg" class="img-fluid" alt="">-->
                        <!--         </div>-->
                        <!--         <div class="block-description">-->
                        <!--            <h6 class="iq-title"><a href="show-details.html">Looters</a></h6>-->
                        <!--            <div class="movie-time d-flex align-items-center my-2">-->
                        <!--               <div class="badge badge-secondary p-1 mr-2">11+</div>-->
                        <!--               <span class="text-white">2h 45m</span>-->
                        <!--            </div>-->
                        <!--            <div class="hover-buttons">-->
                        <!--               <span class="btn btn-hover">-->
                        <!--                  <i class="fa fa-play mr-1" aria-hidden="true"></i>-->
                        <!--                  Play Now-->
                        <!--               </span>-->
                        <!--            </div>-->
                        <!--         </div>-->
                        <!--         <div class="block-social-info">-->
                        <!--            <ul class="list-inline p-0 m-0 music-play-lists">-->
                        <!--                   <li class="share">-->
                        <!--                      <span><i class="ri-share-fill"></i></span>-->
                        <!--                      <div class="share-box">-->
                        <!--                         <div class="d-flex align-items-center">-->
                        <!--                            <a href="https://www.facebook.com/sharer?u=https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>-->
                        <!--                            <a href="https://twitter.com/intent/tweet?text=Currentlyreading" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>-->
                        <!--                            <a href="#" data-link="https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>-->
                        <!--                         </div>-->
                        <!--                      </div>-->
                        <!--                   </li>-->
                        <!--                   <li>-->
                        <!--                       <span><i class="ri-heart-fill"></i></span>-->
                        <!--                       <span class="count-box">19+</span>-->
                        <!--                    </li>-->
                        <!--                  <li><span><i class="ri-add-line"></i></span></li>-->
                         
                        <!--                </ul>-->
                        <!--         </div>-->
                        <!--      </div>-->
                        <!--</li>-->
                        <!--<li class="slide-item">-->
                        <!--      <div class="block-images position-relative">-->
                        <!--         <div class="img-box">-->
                        <!--            <img src="images/upcoming/05.jpg" class="img-fluid" alt="">-->
                        <!--         </div>-->
                        <!--         <div class="block-description">-->
                        <!--            <h6 class="iq-title"><a href="show-details.html">Vugotronic</a></h6>-->
                        <!--            <div class="movie-time d-flex align-items-center my-2">-->
                        <!--               <div class="badge badge-secondary p-1 mr-2">9+</div>-->
                        <!--               <span class="text-white">2h 30m</span>-->
                        <!--            </div>-->
                        <!--            <div class="hover-buttons">-->
                        <!--               <span class="btn btn-hover">-->
                        <!--                  <i class="fa fa-play mr-1" aria-hidden="true"></i>-->
                        <!--                  Play Now-->
                        <!--               </span>-->
                        <!--            </div>-->
                        <!--         </div>-->
                        <!--         <div class="block-social-info">-->
                        <!--            <ul class="list-inline p-0 m-0 music-play-lists">-->
                        <!--                   <li class="share">-->
                        <!--                      <span><i class="ri-share-fill"></i></span>-->
                        <!--                      <div class="share-box">-->
                        <!--                         <div class="d-flex align-items-center">-->
                        <!--                            <a href="https://www.facebook.com/sharer?u=https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>-->
                        <!--                            <a href="https://twitter.com/intent/tweet?text=Currentlyreading" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>-->
                        <!--                            <a href="#" data-link="https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>-->
                        <!--                         </div>-->
                        <!--                      </div>-->
                        <!--                   </li>-->
                        <!--                   <li>-->
                        <!--                       <span><i class="ri-heart-fill"></i></span>-->
                        <!--                       <span class="count-box">19+</span>-->
                        <!--                    </li>-->
                        <!--                  <li><span><i class="ri-add-line"></i></span></li>-->
                         
                        <!--                </ul>-->
                        <!--         </div>-->
                        <!--      </div>-->
                        <!--</li>-->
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
                   <?php foreach($result['category_list'] as $value) { ?>
                  <div class="iq-main-header d-flex align-items-center justify-content-between">
                     <h4 class="main-title">{{$value['name']}}</h4>
                  </div>
                  <div class="favorites-contens">
                     <ul class="favorites-slider list-inline  row p-0 mb-0">
                        <?php foreach($value['video_list'] as $val){ ?>
                        <li class="slide-item">
                              <div class="block-images position-relative">
                                 <div class="img-box">
                                    <img src="{{$val['thumb']}}" class="img-fluid" alt="">
                                 </div>
                                 <div class="block-description">
                                    <h6 class="iq-title"><a href="javascript:void(0)">{{$val['title']}}</a></h6>
                                    <div class="movie-time d-flex align-items-center my-2">
                                       <div class="badge badge-secondary p-1 mr-2"></div>
                                       <span class="text-white"></span>
                                    </div>
                                    <div class="hover-buttons">
                                        <?php if(session()->has('email')){ ?>
                                       <span class="btn btn-hover"><i class="fa fa-play mr-1" aria-hidden="true"></i>
                                          <a href="{{url('/playwebseries/'.$val['id'])}}" target="_blank">Play Now</a>
                                       </span>
                                    <?php }else{ ?>
                                        <span class="btn btn-hover"><i class="fa fa-play mr-1" aria-hidden="true"></i>
                                          <a href="javascript:void(0)" onclick="validateSignIn()">Play Now</a>
                                       </span>
                                     <?php } ?>  
                                    </div>
                                 </div>
                                 <div class="block-social-info">
                                    <ul class="list-inline p-0 m-0 music-play-lists">
                                       <li class="share">
                                          <span><i class="ri-share-fill"></i></span>
                                          <div class="share-box">
                                             <div class="d-flex align-items-center">
                                                <a href="https://www.facebook.com/sharer?u=https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>
                                                <a href="https://twitter.com/intent/tweet?text=Currentlyreading" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>
                                                <a href="#" data-link="https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>
                                             </div>
                                          </div>
                                       </li>
                                       <li>
                                           <span><i class="ri-heart-fill"></i></span>
                                           <span class="count-box"><b>{{round($val['avg_rate'].'/'.$val['total_user_rated'])}}</b></span>
                                        </li>
                                      <li>
                                       <span>
                                         
                                          <?php if($val['is_watch_later'] == "1"){ ?> 
                                            <!--  <a onclick="addToWatchList(<?php //echo $val['id']; ?>,'video')"><i class="ri-add-line"></i></a> -->
                                            <?php }else{ ?>
                                               <a onclick="addToWatchList(<?php echo $val['id']; ?>,'video')"><i class="ri-add-line"></i></a>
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
                  <?php } ?>
               </div>
            </div>
         </div>
      </section>
      <!--<section id="iq-upcoming-movie">-->
      <!--   <div class="container-fluid">-->
      <!--      <div class="row">-->
      <!--         <div class="col-sm-12 overflow-hidden">-->
      <!--            <div class="iq-main-header d-flex align-items-center justify-content-between">-->
      <!--               <h4 class="main-title">Best Bengali Movies</h4>-->
      <!--            </div>-->
      <!--            <div class="upcoming-contens">-->
      <!--               <ul class="favorites-slider list-inline row p-0 mb-0">-->
      <!--                  <li class="slide-item">-->
      <!--                        <div class="block-images position-relative">-->
      <!--                           <div class="img-box">-->
      <!--                              <img src="images/movies/01.jpg" class="img-fluid" alt="">-->
      <!--                           </div>-->
      <!--                           <div class="block-description">-->
      <!--                              <h6 class="iq-title"><a href="show-details.html">The Illusion</a></h6>-->
      <!--                              <div class="movie-time d-flex align-items-center my-2">-->
      <!--                                 <div class="badge badge-secondary p-1 mr-2">10+</div>-->
      <!--                                 <span class="text-white">3h 15m</span>-->
      <!--                              </div>-->
      <!--                              <div class="hover-buttons">-->
      <!--                                 <span class="btn btn-hover"><i class="fa fa-play mr-1" aria-hidden="true"></i>-->
      <!--                                    Play-->
      <!--                                    Now</span>-->
      <!--                              </div>-->
      <!--                           </div>-->
      <!--                           <div class="block-social-info">-->
      <!--                              <ul class="list-inline p-0 m-0 music-play-lists">-->
      <!--                                     <li class="share">-->
      <!--                                        <span><i class="ri-share-fill"></i></span>-->
      <!--                                        <div class="share-box">-->
      <!--                                           <div class="d-flex align-items-center">-->
      <!--                                              <a href="https://www.facebook.com/sharer?u=https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>-->
      <!--                                              <a href="https://twitter.com/intent/tweet?text=Currentlyreading" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>-->
      <!--                                              <a href="#" data-link="https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>-->
      <!--                                           </div>-->
      <!--                                        </div>-->
      <!--                                     </li>-->
      <!--                                     <li>-->
      <!--                                         <span><i class="ri-heart-fill"></i></span>-->
      <!--                                         <span class="count-box">19+</span>-->
      <!--                                      </li>-->
      <!--                                    <li><span><i class="ri-add-line"></i></span></li>-->
                         
      <!--                                  </ul>-->
      <!--                           </div>-->
      <!--                        </div>-->
      <!--                  </li>-->
      <!--                  <li class="slide-item">-->
      <!--                        <div class="block-images position-relative">-->
      <!--                           <div class="img-box">-->
      <!--                              <img src="images/movies/02.jpg" class="img-fluid" alt="">-->
      <!--                           </div>-->
      <!--                           <div class="block-description">-->
      <!--                              <h6 class="iq-title"><a href="show-details.html">Burning</a></h6>-->
      <!--                              <div class="movie-time d-flex align-items-center my-2">-->
      <!--                                 <div class="badge badge-secondary p-1 mr-2">13+</div>-->
      <!--                                 <span class="text-white">2h 20m</span>-->
      <!--                              </div>-->
      <!--                              <div class="hover-buttons">-->
      <!--                                 <span class="btn btn-hover"><i class="fa fa-play mr-1" aria-hidden="true"></i>-->
      <!--                                    Play-->
      <!--                                    Now</span>-->
      <!--                              </div>-->
      <!--                           </div>-->
      <!--                           <div class="block-social-info">-->
      <!--                              <ul class="list-inline p-0 m-0 music-play-lists">-->
      <!--                                     <li class="share">-->
      <!--                                        <span><i class="ri-share-fill"></i></span>-->
      <!--                                        <div class="share-box">-->
      <!--                                           <div class="d-flex align-items-center">-->
      <!--                                              <a href="https://www.facebook.com/sharer?u=https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>-->
      <!--                                              <a href="https://twitter.com/intent/tweet?text=Currentlyreading" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>-->
      <!--                                              <a href="#" data-link="https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>-->
      <!--                                           </div>-->
      <!--                                        </div>-->
      <!--                                     </li>-->
      <!--                                     <li>-->
      <!--                                         <span><i class="ri-heart-fill"></i></span>-->
      <!--                                         <span class="count-box">19+</span>-->
      <!--                                      </li>-->
      <!--                                    <li><span><i class="ri-add-line"></i></span></li>-->
                         
      <!--                                  </ul>-->
      <!--                           </div>-->
      <!--                        </div>-->
      <!--                  </li>-->
      <!--                  <li class="slide-item">-->
      <!--                        <div class="block-images position-relative">-->
      <!--                           <div class="img-box">-->
      <!--                              <img src="images/movies/03.jpg" class="img-fluid" alt="">-->
      <!--                           </div>-->
      <!--                           <div class="block-description">-->
      <!--                              <h6 class="iq-title"><a href="show-details.html">Hubby Kubby</a></h6>-->
      <!--                              <div class="movie-time d-flex align-items-center my-2">-->
      <!--                                 <div class="badge badge-secondary p-1 mr-2">9+</div>-->
      <!--                                 <span class="text-white">2h 40m</span>-->
      <!--                              </div>-->
      <!--                              <div class="hover-buttons">-->
      <!--                                 <span class="btn btn-hover"><i class="fa fa-play mr-1" aria-hidden="true"></i>-->
      <!--                                    Play-->
      <!--                                    Now</span>-->
      <!--                              </div>-->
      <!--                           </div>-->
      <!--                           <div class="block-social-info">-->
      <!--                              <ul class="list-inline p-0 m-0 music-play-lists">-->
      <!--                                     <li class="share">-->
      <!--                                        <span><i class="ri-share-fill"></i></span>-->
      <!--                                        <div class="share-box">-->
      <!--                                           <div class="d-flex align-items-center">-->
      <!--                                              <a href="https://www.facebook.com/sharer?u=https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>-->
      <!--                                              <a href="https://twitter.com/intent/tweet?text=Currentlyreading" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>-->
      <!--                                              <a href="#" data-link="https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>-->
      <!--                                           </div>-->
      <!--                                        </div>-->
      <!--                                     </li>-->
      <!--                                     <li>-->
      <!--                                         <span><i class="ri-heart-fill"></i></span>-->
      <!--                                         <span class="count-box">19+</span>-->
      <!--                                      </li>-->
      <!--                                    <li><span><i class="ri-add-line"></i></span></li>-->
                         
      <!--                                  </ul>-->
      <!--                           </div>-->
      <!--                        </div>-->
      <!--                  </li>-->
      <!--                  <li class="slide-item">-->
      <!--                        <div class="block-images position-relative">-->
      <!--                           <div class="img-box">-->
      <!--                              <img src="images/movies/04.jpg" class="img-fluid" alt="">-->
      <!--                           </div>-->
      <!--                           <div class="block-description">-->
      <!--                              <h6 class="iq-title"><a href="show-details.html">Open Dead Shot</a></h6>-->
      <!--                              <div class="movie-time d-flex align-items-center my-2">-->
      <!--                                 <div class="badge badge-secondary p-1 mr-2">16+</div>-->
      <!--                                 <span class="text-white">1h 40m</span>-->
      <!--                              </div>-->
      <!--                              <div class="hover-buttons">-->
      <!--                                 <span class="btn btn-hover"><i class="fa fa-play mr-1" aria-hidden="true"></i>-->
      <!--                                    Play-->
      <!--                                    Now</span>-->
      <!--                              </div>-->
      <!--                           </div>-->
      <!--                           <div class="block-social-info">-->
      <!--                              <ul class="list-inline p-0 m-0 music-play-lists">-->
      <!--                                     <li class="share">-->
      <!--                                        <span><i class="ri-share-fill"></i></span>-->
      <!--                                        <div class="share-box">-->
      <!--                                           <div class="d-flex align-items-center">-->
      <!--                                              <a href="https://www.facebook.com/sharer?u=https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>-->
      <!--                                              <a href="https://twitter.com/intent/tweet?text=Currentlyreading" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>-->
      <!--                                              <a href="#" data-link="https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>-->
      <!--                                           </div>-->
      <!--                                        </div>-->
      <!--                                     </li>-->
      <!--                                     <li>-->
      <!--                                         <span><i class="ri-heart-fill"></i></span>-->
      <!--                                         <span class="count-box">19+</span>-->
      <!--                                      </li>-->
      <!--                                    <li><span><i class="ri-add-line"></i></span></li>-->
                         
      <!--                                  </ul>-->
      <!--                           </div>-->
      <!--                        </div>-->
      <!--                  </li>-->
      <!--                  <li class="slide-item">-->
      <!--                        <div class="block-images position-relative">-->
      <!--                           <div class="img-box">-->
      <!--                              <img src="images/movies/05.jpg" class="img-fluid" alt="">-->
      <!--                           </div>-->
      <!--                           <div class="block-description">-->
      <!--                              <h6 class="iq-title"><a href="show-details.html">Jumboo Queen</a></h6>-->
      <!--                              <div class="movie-time d-flex align-items-center my-2">-->
      <!--                                 <div class="badge badge-secondary p-1 mr-2">15+</div>-->
      <!--                                 <span class="text-white">3h</span>-->
      <!--                              </div>-->
      <!--                              <div class="hover-buttons">-->
      <!--                                 <span class="btn btn-hover"><i class="fa fa-play mr-1" aria-hidden="true"></i>-->
      <!--                                    Play-->
      <!--                                    Now</span>-->
      <!--                              </div>-->
      <!--                           </div>-->
      <!--                           <div class="block-social-info">-->
      <!--                              <ul class="list-inline p-0 m-0 music-play-lists">-->
      <!--                                     <li class="share">-->
      <!--                                        <span><i class="ri-share-fill"></i></span>-->
      <!--                                        <div class="share-box">-->
      <!--                                           <div class="d-flex align-items-center">-->
      <!--                                              <a href="https://www.facebook.com/sharer?u=https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>-->
      <!--                                              <a href="https://twitter.com/intent/tweet?text=Currentlyreading" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>-->
      <!--                                              <a href="#" data-link="https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>-->
      <!--                                           </div>-->
      <!--                                        </div>-->
      <!--                                     </li>-->
      <!--                                     <li>-->
      <!--                                         <span><i class="ri-heart-fill"></i></span>-->
      <!--                                         <span class="count-box">19+</span>-->
      <!--                                      </li>-->
      <!--                                    <li><span><i class="ri-add-line"></i></span></li>-->
                         
      <!--                                  </ul>-->
      <!--                           </div>-->
      <!--                        </div>-->
      <!--                  </li>-->
      <!--               </ul>-->
      <!--            </div>-->
      <!--         </div>-->
      <!--      </div>-->
      <!--   </div>-->
      <!--</section>-->
      <!--<section id="iq-suggestede">-->
      <!--   <div class="container-fluid">-->
      <!--      <div class="row">-->
      <!--         <div class="col-sm-12 overflow-hidden">-->
      <!--            <div class="iq-main-header d-flex align-items-center justify-content-between">-->
      <!--               <h4 class="main-title">Movies We Recommend</h4>-->
      <!--            </div>-->
      <!--            <div class="suggestede-contens">-->
      <!--               <ul class="list-inline favorites-slider row p-0 mb-0">-->
      <!--                  <li class="slide-item">-->
      <!--                        <div class="block-images position-relative">-->
      <!--                           <div class="img-box">-->
      <!--                              <img src="images/movies/06.jpg" class="img-fluid" alt="">-->
      <!--                           </div>-->
      <!--                           <div class="block-description">-->
      <!--                              <h6 class="iq-title"><a href="show-details.html">The Lost Journey</a></h6>-->
      <!--                              <div class="movie-time d-flex align-items-center my-2">-->
      <!--                                 <div class="badge badge-secondary p-1 mr-2">20+</div>-->
      <!--                                 <span class="text-white">2h 15m</span>-->
      <!--                              </div>-->
      <!--                              <div class="hover-buttons">-->
      <!--                                 <span class="btn btn-hover"><i class="fa fa-play mr-1" aria-hidden="true"></i>-->
      <!--                                    Play-->
      <!--                                    Now</span>-->
      <!--                              </div>-->
      <!--                           </div>-->
      <!--                           <div class="block-social-info">-->
      <!--                              <ul class="list-inline p-0 m-0 music-play-lists">-->
      <!--                                     <li class="share">-->
      <!--                                        <span><i class="ri-share-fill"></i></span>-->
      <!--                                        <div class="share-box">-->
      <!--                                           <div class="d-flex align-items-center">-->
      <!--                                              <a href="https://www.facebook.com/sharer?u=https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>-->
      <!--                                              <a href="https://twitter.com/intent/tweet?text=Currentlyreading" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>-->
      <!--                                              <a href="#" data-link="https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>-->
      <!--                                           </div>-->
      <!--                                        </div>-->
      <!--                                     </li>-->
      <!--                                     <li>-->
      <!--                                         <span><i class="ri-heart-fill"></i></span>-->
      <!--                                         <span class="count-box">19+</span>-->
      <!--                                      </li>-->
      <!--                                    <li><span><i class="ri-add-line"></i></span></li>-->
                         
      <!--                                  </ul>-->
      <!--                           </div>-->
      <!--                        </div>-->
      <!--                  </li>-->
      <!--                  <li class="slide-item">-->
      <!--                        <div class="block-images position-relative">-->
      <!--                           <div class="img-box">-->
      <!--                              <img src="images/movies/07.jpg" class="img-fluid" alt="">-->
      <!--                           </div>-->
      <!--                           <div class="block-description">-->
      <!--                              <h6 class="iq-title"><a href="show-details.html">Boop Bitty</a></h6>-->
      <!--                              <div class="movie-time d-flex align-items-center my-2">-->
      <!--                                 <div class="badge badge-secondary p-1 mr-2">11+</div>-->
      <!--                                 <span class="text-white">2h 30m</span>-->
      <!--                              </div>-->
      <!--                              <div class="hover-buttons">-->
      <!--                                 <span class="btn btn-hover"><i class="fa fa-play mr-1" aria-hidden="true"></i>-->
      <!--                                    Play-->
      <!--                                    Now</span>-->
      <!--                              </div>-->
      <!--                           </div>-->
      <!--                           <div class="block-social-info">-->
      <!--                              <ul class="list-inline p-0 m-0 music-play-lists">-->
      <!--                                     <li class="share">-->
      <!--                                        <span><i class="ri-share-fill"></i></span>-->
      <!--                                        <div class="share-box">-->
      <!--                                           <div class="d-flex align-items-center">-->
      <!--                                              <a href="https://www.facebook.com/sharer?u=https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>-->
      <!--                                              <a href="https://twitter.com/intent/tweet?text=Currentlyreading" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>-->
      <!--                                              <a href="#" data-link="https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>-->
      <!--                                           </div>-->
      <!--                                        </div>-->
      <!--                                     </li>-->
      <!--                                     <li>-->
      <!--                                         <span><i class="ri-heart-fill"></i></span>-->
      <!--                                         <span class="count-box">19+</span>-->
      <!--                                      </li>-->
      <!--                                    <li><span><i class="ri-add-line"></i></span></li>-->
                         
      <!--                                  </ul>-->
      <!--                           </div>-->
      <!--                        </div>-->
      <!--                  </li>-->
      <!--                  <li class="slide-item">-->
      <!--                        <div class="block-images position-relative">-->
      <!--                           <div class="img-box">-->
      <!--                              <img src="images/movies/08.jpg" class="img-fluid" alt="">-->
      <!--                           </div>-->
      <!--                           <div class="block-description">-->
      <!--                              <h6 class="iq-title"><a href="show-details.html">Unknown Land</a></h6>-->
      <!--                              <div class="movie-time d-flex align-items-center my-2">-->
      <!--                                 <div class="badge badge-secondary p-1 mr-2">17+</div>-->
      <!--                                 <span class="text-white">2h 30m</span>-->
      <!--                              </div>-->
      <!--                              <div class="hover-buttons">-->
      <!--                                 <span class="btn btn-hover"><i class="fa fa-play mr-1" aria-hidden="true"></i>-->
      <!--                                    Play-->
      <!--                                    Now</span>-->
      <!--                              </div>-->
      <!--                           </div>-->
      <!--                           <div class="block-social-info">-->
      <!--                              <ul class="list-inline p-0 m-0 music-play-lists">-->
      <!--                                     <li class="share">-->
      <!--                                        <span><i class="ri-share-fill"></i></span>-->
      <!--                                        <div class="share-box">-->
      <!--                                           <div class="d-flex align-items-center">-->
      <!--                                              <a href="https://www.facebook.com/sharer?u=https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>-->
      <!--                                              <a href="https://twitter.com/intent/tweet?text=Currentlyreading" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>-->
      <!--                                              <a href="#" data-link="https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>-->
      <!--                                           </div>-->
      <!--                                        </div>-->
      <!--                                     </li>-->
      <!--                                     <li>-->
      <!--                                         <span><i class="ri-heart-fill"></i></span>-->
      <!--                                         <span class="count-box">19+</span>-->
      <!--                                      </li>-->
      <!--                                    <li><span><i class="ri-add-line"></i></span></li>-->
                         
      <!--                                  </ul>-->
      <!--                           </div>-->
      <!--                        </div>-->
      <!--                  </li>-->
      <!--                  <li class="slide-item">-->
      <!--                        <div class="block-images position-relative">-->
      <!--                           <div class="img-box">-->
      <!--                              <img src="images/movies/09.jpg" class="img-fluid" alt="">-->
      <!--                           </div>-->
      <!--                           <div class="block-description">-->
      <!--                              <h6 class="iq-title"><a href="show-details.html">Blood Block</a></h6>-->
      <!--                              <div class="movie-time d-flex align-items-center my-2">-->
      <!--                                 <div class="badge badge-secondary p-1 mr-2">13+</div>-->
      <!--                                 <span class="text-white">2h 30m</span>-->
      <!--                              </div>-->
      <!--                              <div class="hover-buttons">-->
      <!--                                 <span class="btn btn-hover"><i class="fa fa-play mr-1" aria-hidden="true"></i>-->
      <!--                                    Play-->
      <!--                                    Now</span>-->
      <!--                              </div>-->
      <!--                           </div>-->
      <!--                           <div class="block-social-info">-->
      <!--                              <ul class="list-inline p-0 m-0 music-play-lists">-->
      <!--                                     <li class="share">-->
      <!--                                        <span><i class="ri-share-fill"></i></span>-->
      <!--                                        <div class="share-box">-->
      <!--                                           <div class="d-flex align-items-center">-->
      <!--                                              <a href="https://www.facebook.com/sharer?u=https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>-->
      <!--                                              <a href="https://twitter.com/intent/tweet?text=Currentlyreading" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>-->
      <!--                                              <a href="#" data-link="https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>-->
      <!--                                           </div>-->
      <!--                                        </div>-->
      <!--                                     </li>-->
      <!--                                     <li>-->
      <!--                                         <span><i class="ri-heart-fill"></i></span>-->
      <!--                                         <span class="count-box">19+</span>-->
      <!--                                      </li>-->
      <!--                                    <li><span><i class="ri-add-line"></i></span></li>-->
                         
      <!--                                  </ul>-->
      <!--                           </div>-->
      <!--                        </div>-->
      <!--                  </li>-->
      <!--                  <li class="slide-item">-->
      <!--                        <div class="block-images position-relative">-->
      <!--                           <div class="img-box">-->
      <!--                              <img src="images/movies/10.jpg" class="img-fluid" alt="">-->
      <!--                           </div>-->
      <!--                           <div class="block-description">-->
      <!--                              <h6 class="iq-title"><a href="show-details.html">Champions</a></h6>-->
      <!--                              <div class="movie-time d-flex align-items-center my-2">-->
      <!--                                 <div class="badge badge-secondary p-1 mr-2">13+</div>-->
      <!--                                 <span class="text-white">2h 30m</span>-->
      <!--                              </div>-->
      <!--                              <div class="hover-buttons">-->
      <!--                                 <span class="btn btn-hover"><i class="fa fa-play mr-1" aria-hidden="true"></i>-->
      <!--                                    Play-->
      <!--                                    Now</span>-->
      <!--                              </div>-->
      <!--                           </div>-->
      <!--                           <div class="block-social-info">-->
      <!--                              <ul class="list-inline p-0 m-0 music-play-lists">-->
      <!--                                     <li class="share">-->
      <!--                                        <span><i class="ri-share-fill"></i></span>-->
      <!--                                        <div class="share-box">-->
      <!--                                           <div class="d-flex align-items-center">-->
      <!--                                              <a href="https://www.facebook.com/sharer?u=https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-facebook-fill"></i></a>-->
      <!--                                              <a href="https://twitter.com/intent/tweet?text=Currentlyreading" target="_blank" rel="noopener noreferrer" class="share-ico" tabindex="0"><i class="ri-twitter-fill"></i></a>-->
      <!--                                              <a href="#" data-link="https://iqonic.design/wp-themes/streamit_wp/movie/shadow/" class="share-ico iq-copy-link" tabindex="0"><i class="ri-links-fill"></i></a>-->
      <!--                                           </div>-->
      <!--                                        </div>-->
      <!--                                     </li>-->
      <!--                                     <li>-->
      <!--                                         <span><i class="ri-heart-fill"></i></span>-->
      <!--                                         <span class="count-box">19+</span>-->
      <!--                                      </li>-->
      <!--                                    <li><span><i class="ri-add-line"></i></span></li>-->
                         
      <!--                                  </ul>-->
      <!--                           </div>-->
      <!--                        </div>-->
      <!--                  </li>-->
      <!--               </ul>-->
      <!--            </div>-->
      <!--         </div>-->
      <!--      </div>-->
      <!--   </div>-->
      <!--</section>-->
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
                                   //window.location = "https://masstv.app";
                               }, 1000);
                           });

                           }
                        }
                      });

            }
        </script>
   @endsection