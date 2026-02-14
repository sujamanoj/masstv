<!doctype html>
<?php
  if(session()->has('email')){
  $data = session()->all();
  $user_email = $data['email'];
  //print_r($data['user_id']);die;
}
?>
<html lang="en-US">
   <head>
      <!-- Required meta tags -->
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
       <meta name="csrf-token" content="{{ csrf_token() }}">
      <title>MassTV</title>
      <!-- Favicon -->
      <link rel="shortcut icon" href="{!!asset('public/assets/frontend/images/logo_new.png')!!}" />
      <!-- Bootstrap CSS -->
      <link rel="stylesheet" href="{!!asset('public/assets/frontend/css/bootstrap.min.css')!!}" />
      <!-- Typography CSS -->
      <link rel="stylesheet" href="{!!asset('public/assets/frontend/css/typography.css')!!}">
      <!-- Style -->
      <link rel="stylesheet" href="{!!asset('public/assets/frontend/css/style.css')!!}" />
      <!-- Responsive -->
      <link rel="stylesheet" href="{!!asset('public/assets/frontend/css/responsive.css')!!}" />
      
   </head>
    <body oncontextmenu="return false;"> 
      <!-- loader Start -->
      <div id="loading">
         <div id="loading-center">
         </div>
      </div>
      <!-- loader END -->
      <!-- Header -->
      <header id="main-header">
         <div class="main-header">
            <div class="container-fluid">
               <div class="row">
                  <div class="col-sm-12">
                     <nav class="navbar navbar-expand-lg navbar-light p-0">
                        <a href="#" class="navbar-toggler c-toggler" data-toggle="collapse"
                           data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                           aria-expanded="false" aria-label="Toggle navigation">
                           <div class="navbar-toggler-icon" data-toggle="collapse">
                              <span class="navbar-menu-icon navbar-menu-icon--top"></span>
                              <span class="navbar-menu-icon navbar-menu-icon--middle"></span>
                              <span class="navbar-menu-icon navbar-menu-icon--bottom"></span>
                           </div>
                        </a>
                        <a class="navbar-brand" href="{{url('/')}}"> <img class="img-fluid logo" src="{!!asset('public/assets/frontend/images/logo_new.png')!!}"
                           alt="masstv" /> </a>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                           <div class="menu-main-menu-container">
                              <ul id="top-menu" class="navbar-nav ml-auto">
                                 <li class="menu-item">
                                    <a href="{{url('/')}}">Home</a>
                                 </li>
                                <?php if(session()->has('email')){ ?> 
                                 <li class="menu-item">
                                    <a href="{{url('/livetv')}}">LIVE TV</a>
                                 </li> 
                                 <?php }else{ ?>
                                    <li class="menu-item">
                                    <a href="javascript:void(0)" onclick="validateSignIn()">LIVE TV</a>
                                 </li> 
                                <?php } ?>
                                 <?php if($streamdetails->status == 1){ ?>
                                 <li class="menu-item">
                                    <a href="{{url('/masstvstreaming')}}">LIVE STREAMING</a>
                                 </li>
                                 <?php } ?>
                                 <?php if(session()->has('email')){ ?> 
                                 <li class="menu-item">
                                    <a href="{{url('/original')}}">ORIGINALS</a>
                                 </li>
                                  <?php }else{ ?>
                                    <li class="menu-item">
                                     <a href="javascript:void(0)" onclick="validateSignIn()">ORIGINALS</a>
                                 </li> 
                                <?php } ?>
                                 <!--<li class="menu-item">-->
                                 <!--   <a href="#">WEB SERIES</a>-->
                                 <!--</li>-->
                                 <?php if(session()->has('email')){ ?>
                                 <li class="menu-item">
                                    <a href="{{url('/webcontent')}}">SUBMIT YOUR CONTENT</a>
                                 </li> 
                                  <?php }else{ ?>
                                    <li class="menu-item">
                                     <a href="javascript:void(0)" onclick="validateSignIn()">SUBMIT YOUR CONTENT</a>
                                 </li> 
                                <?php } ?>                                                             
                                 <!-- <li class="menu-item">
                                    <a href="movie-category.html">Blog</a>
                                 </li> -->
                                 <!--<li class="menu-item">-->
                                 <!--   <a href="#">Pages</a>-->
                                 <!--   <ul class="sub-menu">-->
                                       <!--<li class="menu-item"><a href="{{url('/aboutus')}}">About Us</a></li>-->
                                 <!--      <li class="menu-item "><a href="{{url('/contact')}}">Contact</a></li>-->
                                 <!--      <li class="menu-item"><a href="{{url('/faq')}}">FAQ</a></li>-->
                                 <!--      <li class="menu-item"><a href="{{url('/policy')}}">Privacy-Policy</a></li>-->
                                      <!--  <li class="menu-item"><a href="#">Pricing</a> -->
                                 <!--      <ul class="sub-menu">-->
                                 <!--         <li class="menu-item"><a href="pricing-plan-1.html">Pricing Plan 1</a></li>-->
                                 <!--         <li class="menu-item"><a href="pricing-plan-2.html">Pricing Plan 2</a></li>-->
                                 <!--      </ul>-->
                                 <!--   </li> -->
                                 <!--   </ul>-->
                                 <!--</li>-->
                              </ul>
                           </div>
                        </div>
                        <div class="mobile-more-menu">
                           <a href="javascript:void(0);" class="more-toggle" id="dropdownMenuButton"
                              data-toggle="more-toggle" aria-haspopup="true" aria-expanded="false">
                           <i class="ri-more-line"></i>
                           </a>
                           <div class="more-menu" aria-labelledby="dropdownMenuButton">
                              <div class="navbar-right position-relative">
                                 <ul class="d-flex align-items-center justify-content-end list-inline m-0">
                                    <!--<li>-->
                                    <!--   <a href="#" class="search-toggle">-->
                                    <!--   <i class="ri-search-line"></i>-->
                                    <!--   </a>-->
                                    <!--   <div class="search-box iq-search-bar">-->
                                    <!--      <form action="#" class="searchbox">-->
                                    <!--         <div class="form-group position-relative">-->
                                    <!--            <input type="text" class="text search-input font-size-12"-->
                                    <!--               placeholder="type here to search...">-->
                                    <!--            <i class="search-link ri-search-line"></i>-->
                                    <!--         </div>-->
                                    <!--      </form>-->
                                    <!--   </div>-->
                                    <!--</li>-->
                                    <li class="nav-item nav-icon">
                                       <a href="#" class="search-toggle position-relative">
                                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="22"
                                             height="22" class="noti-svg">
                                             <path fill="none" d="M0 0h24v24H0z" />
                                             <path
                                                d="M18 10a6 6 0 1 0-12 0v8h12v-8zm2 8.667l.4.533a.5.5 0 0 1-.4.8H4a.5.5 0 0 1-.4-.8l.4-.533V10a8 8 0 1 1 16 0v8.667zM9.5 21h5a2.5 2.5 0 1 1-5 0z" />
                                          </svg>
                                          <span class="bg-danger dots"></span>
                                       </a>
                                       <div class="iq-sub-dropdown">
                                          <div class="iq-card shadow-none m-0">
                                             <div class="iq-card-body">
                                                  <?php if(!empty($notification)){
                                                       foreach($notification as $notify){
                                                ?> 
                                                <a href="#" class="iq-sub-card">
                                                   <div class="media align-items-center">
                                                      <img src="{{$notify->thumb}}" class="img-fluid mr-3"
                                                         alt="masstv" />
                                                      <div class="media-body">
                                                         <h6 class="mb-0 ">{{$notify->title}}</h6>
                                                         <small class="font-size-12"> just now</small>
                                                      </div>
                                                   </div>
                                                </a>
                                                <?php } }else{ ?>
                                                  <a href="#" class="iq-sub-card">
                                                   <div class="media align-items-center">
                                                      <img src="{!!asset('public/assets/frontend/images/notify/thumb-1.jpg')!!}" class="img-fluid mr-3"
                                                         alt="masstv" />
                                                      <div class="media-body">
                                                         <h6 class="mb-0 ">No Notification</h6>
                                                         <small class="font-size-12"> received</small>
                                                      </div>
                                                   </div>
                                                </a>
                                                <?php } ?>
                                                <!-- <a href="#" class="iq-sub-card">
                                                   <div class="media align-items-center">
                                                      <img src="{!!asset('public/assets/frontend/images/notify/thumb-1.jpg')!!}" class="img-fluid mr-3"
                                                         alt="streamit" />
                                                      <div class="media-body">
                                                         <h6 class="mb-0 ">Boop Bitty</h6>
                                                         <small class="font-size-12"> just now</small>
                                                      </div>
                                                   </div>
                                                </a>
                                                <a href="#" class="iq-sub-card">
                                                   <div class="media align-items-center">
                                                      <img src="{!!asset('public/assets/frontend/images/notify/thumb-2.jpg')!!}" class="img-fluid mr-3"
                                                         alt="streamit" />
                                                      <div class="media-body">
                                                         <h6 class="mb-0 ">The Last Breath</h6>
                                                         <small class="font-size-12">15 minutes ago</small>
                                                      </div>
                                                   </div>
                                                </a>
                                                <a href="#" class="iq-sub-card">
                                                   <div class="media align-items-center">
                                                      <img src="{!!asset('public/assets/frontend/images/notify/thumb-3.jpg')!!}" class="img-fluid mr-3"
                                                         alt="streamit" />
                                                      <div class="media-body">
                                                         <h6 class="mb-0 ">The Hero Camp</h6>
                                                         <small class="font-size-12">1 hour ago</small>
                                                      </div>
                                                   </div>
                                                </a> -->
                                             </div>
                                          </div>
                                       </div>
                                    </li>
                                    <li>
                                       <a href="#" class="iq-user-dropdown search-toggle d-flex align-items-center">
                                       <?php if(session()->has('email')){ 
                                          $data = session()->all();
                                         // $user_image = $data['profile_picture'];
                                          $user_image = '';
                                         ?> 
                                          <img src="{{$user_image}}" class="img-fluid avatar-40 rounded-circle"
                                          alt="user">
                                       <?php }else{ ?>  
                                       <!-- <img src="{!!asset('public/assets/frontend/images/user/kkk.jpeg')!!}" class="img-fluid avatar-40 rounded-circle"
                                          alt="user"> -->
                                          <h6>Login</h6>
                                       <?php } ?>   
                                       </a>
                                       <div class="iq-sub-dropdown iq-user-dropdown">
                                          <div class="iq-card shadow-none m-0">
                                             <div class="iq-card-body p-0 pl-3 pr-3">
                                                 <?php if(session()->has('email')){ ?>
                                                <a href="{{url('/manageprofile')}}" class="iq-sub-card setting-dropdown">
                                                   <div class="media align-items-center">
                                                      <div class="right-icon">
                                                         <i class="ri-file-user-line text-primary"></i>
                                                      </div>
                                                      <div class="media-body ml-3">
                                                         <h6 class="mb-0 ">Manage Profile</h6>
                                                      </div>
                                                   </div>
                                                </a>
                                             <?php }else{ ?>
                                                 <a href="javascript:void(0)" onclick="validateSignIn()" class="iq-sub-card setting-dropdown">
                                                   <div class="media align-items-center">
                                                      <div class="right-icon">
                                                         <i class="ri-file-user-line text-primary"></i>
                                                      </div>
                                                      <div class="media-body ml-3">
                                                         <h6 class="mb-0 ">Manage Profile</h6>
                                                      </div>
                                                   </div>
                                                </a>
                                             <?php } ?>   
                                               <!--  <a href="setting.html" class="iq-sub-card setting-dropdown">
                                                   <div class="media align-items-center">
                                                      <div class="right-icon">
                                                         <i class="ri-settings-4-line text-primary"></i>
                                                      </div>
                                                      <div class="media-body ml-3">
                                                         <h6 class="mb-0 ">Settings</h6>
                                                      </div>
                                                   </div>
                                                </a> -->
                                                <!-- <a href="pricing-plan.html" class="iq-sub-card setting-dropdown">
                                                   <div class="media align-items-center">
                                                      <div class="right-icon">
                                                         <i class="ri-settings-4-line text-primary"></i>
                                                      </div>
                                                      <div class="media-body ml-3">
                                                         <h6 class="mb-0 ">Pricing Plan</h6>
                                                      </div>
                                                   </div>
                                                </a> -->
                                                <?php if(session()->has('email')){ ?>
                                                    <a href="{{url('/logout-web')}}" class="iq-sub-card setting-dropdown">
                                                   <div class="media align-items-center">
                                                      <div class="right-icon">
                                                         <i class="ri-logout-circle-line text-primary"></i>
                                                      </div>
                                                      <div class="media-body ml-3">
                                                         <h6 class="mb-0">Logout</h6>
                                                      </div>
                                                   </div>
                                                </a>
                                             <?php }else{ ?>
                                                <a href="{{url('/googlelogin')}}" class="iq-sub-card setting-dropdown">
                                                   <div class="media align-items-center">
                                                      <div class="right-icon">
                                                         <i class="ri-logout-circle-line text-primary"></i>
                                                      </div>
                                                      <div class="media-body ml-3">
                                                         <h6 class="mb-0">Login</h6>
                                                      </div>
                                                   </div>
                                                </a>
                                               <?php } ?> 
                                             </div>
                                          </div>
                                       </div>
                                    </li>
                                 </ul>
                              </div>
                           </div>
                        </div>
                        <div class="navbar-right menu-right">
                           <ul class="d-flex align-items-center list-inline m-0">
                              <!--<li class="nav-item nav-icon">-->
                              <!--   <a href="#" class="search-toggle device-search">-->
                              <!--   <i class="ri-search-line"></i>-->
                              <!--   </a>-->
                              <!--   <div class="search-box iq-search-bar d-search">-->
                              <!--      <form action="#" class="searchbox">-->
                              <!--         <div class="form-group position-relative">-->
                              <!--            <input type="text" class="text search-input font-size-12"-->
                              <!--               placeholder="type here to search...">-->
                              <!--            <i class="search-link ri-search-line"></i>-->
                              <!--         </div>-->
                              <!--      </form>-->
                              <!--   </div>-->
                              <!--</li>-->
                              <li class="nav-item nav-icon">
                                 <a href="#" class="search-toggle" data-toggle="search-toggle">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="22" height="22"
                                       class="noti-svg">
                                       <path fill="none" d="M0 0h24v24H0z" />
                                       <path
                                          d="M18 10a6 6 0 1 0-12 0v8h12v-8zm2 8.667l.4.533a.5.5 0 0 1-.4.8H4a.5.5 0 0 1-.4-.8l.4-.533V10a8 8 0 1 1 16 0v8.667zM9.5 21h5a2.5 2.5 0 1 1-5 0z" />
                                    </svg>
                                    <span class="bg-danger dots"></span>
                                 </a>
                                 <div class="iq-sub-dropdown">
                                    <div class="iq-card shadow-none m-0">
                                       <div class="iq-card-body">
                                            <?php if(!empty($notification)){
                                                       foreach($notification as $notify){
                                                ?> 
                                                <a href="#" class="iq-sub-card">
                                                   <div class="media align-items-center">
                                                      <img src="{{$notify->thumb}}" class="img-fluid mr-3"
                                                         alt="masstv" />
                                                      <div class="media-body">
                                                         <h6 class="mb-0 ">{{$notify->title}}</h6>
                                                         <small class="font-size-12">{{$notify->created_at}}</small>
                                                      </div>
                                                   </div>
                                                </a>
                                                <?php } }else{ ?>
                                                  <a href="#" class="iq-sub-card">
                                                   <div class="media align-items-center">
                                                      <img src="{!!asset('public/assets/frontend/images/notify/thumb-1.jpg')!!}" class="img-fluid mr-3"
                                                         alt="masstv" />
                                                      <div class="media-body">
                                                         <h6 class="mb-0 ">No Notification</h6>
                                                         <small class="font-size-12"> received</small>
                                                      </div>
                                                   </div>
                                                </a>
                                                <?php } ?>
                                         <!--  <a href="#" class="iq-sub-card">
                                             <div class="media align-items-center">
                                                <img src="{!!asset('public/assets/frontend/images/notify/thumb-1.jpg')!!}" class="img-fluid mr-3"
                                                   alt="streamit" />
                                                <div class="media-body">
                                                   <h6 class="mb-0 ">Boot Bitty</h6>
                                                   <small class="font-size-12"> just now</small>
                                                </div>
                                             </div>
                                          </a>
                                          <a href="#" class="iq-sub-card">
                                             <div class="media align-items-center">
                                                <img src="{!!asset('public/assets/frontend/images/notify/thumb-2.jpg')!!}" class="img-fluid mr-3"
                                                   alt="streamit" />
                                                <div class="media-body">
                                                   <h6 class="mb-0 ">The Last Breath</h6>
                                                   <small class="font-size-12">15 minutes ago</small>
                                                </div>
                                             </div>
                                          </a>
                                          <a href="#" class="iq-sub-card">
                                             <div class="media align-items-center">
                                                <img src="{!!asset('public/assets/frontend/frontend/images/notify/thumb-3.jpg')!!}" class="img-fluid mr-3"
                                                   alt="streamit" />
                                                <div class="media-body">
                                                   <h6 class="mb-0 ">The Hero Camp</h6>
                                                   <small class="font-size-12">1 hour ago</small>
                                                </div>
                                             </div>
                                          </a>  -->
                                       </div>
                                    </div>
                                 </div>
                              </li>
                              <li class="nav-item nav-icon">
                                 <a href="#" class="iq-user-dropdown search-toggle p-0 d-flex align-items-center"
                                    data-toggle="search-toggle">
                                  <?php if(session()->has('email')){ 
                                          $data = session()->all();
                                         // $user_image = $data['profile_picture'];
                                          $user_image = '';
                                         ?> 
                                          <img src="{{$user_image}}" class="img-fluid avatar-40 rounded-circle"
                                          alt="user">
                                       <?php }else{ ?>  
                                      <!--  <img src="{!!asset('public/assets/frontend/images/user/kkk.jpeg')!!}" class="img-fluid avatar-40 rounded-circle"
                                          alt="user"> -->
                                          <h6>Login</h6>
                                       <?php } ?>   
                                 </a>
                                 <div class="iq-sub-dropdown iq-user-dropdown">
                                    <div class="iq-card shadow-none m-0">
                                       <div class="iq-card-body p-0 pl-3 pr-3">
                                          <?php if(session()->has('email')){ ?>
                                                <a href="{{url('/manageprofile')}}" class="iq-sub-card setting-dropdown">
                                                   <div class="media align-items-center">
                                                      <div class="right-icon">
                                                         <i class="ri-file-user-line text-primary"></i>
                                                      </div>
                                                      <div class="media-body ml-3">
                                                         <h6 class="mb-0 ">Manage Profile</h6>
                                                      </div>
                                                   </div>
                                                </a>
                                             <?php }else{ ?>
                                                 <a href="javascript:void(0)" onclick="validateSignIn()" class="iq-sub-card setting-dropdown">
                                                   <div class="media align-items-center">
                                                      <div class="right-icon">
                                                         <i class="ri-file-user-line text-primary"></i>
                                                      </div>
                                                      <div class="media-body ml-3">
                                                         <h6 class="mb-0 ">Manage Profile</h6>
                                                      </div>
                                                   </div>
                                                </a>
                                             <?php } ?>   
                                         <!--  <a href="setting.html" class="iq-sub-card setting-dropdown">
                                             <div class="media align-items-center">
                                                <div class="right-icon">
                                                   <i class="ri-settings-4-line text-primary"></i>
                                                </div>
                                                <div class="media-body ml-3">
                                                   <h6 class="my-0 ">Settings</h6>
                                                </div>
                                             </div>
                                          </a> -->
                                          <!-- <a href="pricing-plan.html" class="iq-sub-card setting-dropdown">
                                             <div class="media align-items-center">
                                                <div class="right-icon">
                                                   <i class="ri-settings-4-line text-primary"></i>
                                                </div>
                                                <div class="media-body ml-3">
                                                   <h6 class="my-0 ">Pricing Plan</h6>
                                                </div>
                                             </div>
                                          </a> -->
                                          <?php if(session()->has('email')){ ?>
                                          <a href="{{url('/logout-web')}}" class="iq-sub-card setting-dropdown">
                                             <div class="media align-items-center">
                                                <div class="right-icon">
                                                   <i class="ri-logout-circle-line text-primary"></i>
                                                </div>
                                                <div class="media-body ml-3">
                                                   <h6 class="my-0 ">Logout</h6>
                                                </div>
                                             </div>
                                          </a>
                                              <?php }else{ ?>  
                                           <a href="{{url('/googlelogin')}}" class="iq-sub-card setting-dropdown">
                                                   <div class="media align-items-center">
                                                      <div class="right-icon">
                                                         <i class="ri-logout-circle-line text-primary"></i>
                                                      </div>
                                                      <div class="media-body ml-3">
                                                         <h6 class="mb-0">Login</h6>
                                                      </div>
                                                   </div>
                                                </a>
                                         <?php } ?> 
                                       </div>
                                    </div>
                                 </div>
                              </li>
                           </ul>
                        </div>
                     </nav>
                     <div class="nav-overlay"></div>
                  </div>
               </div>
            </div>
         </div>
      </header>
      <!-- Header End -->

       <div class="col-md-12 col-lg-12 col-sm-12">

       @yield('content')

       </div>


         <!-- Footer Start -->
        <footer id="contact" class="footer-one iq-bg-dark">
     
        <!-- Address -->
        <div class="footer-top">
            <div class="container-fluid">
                <div class="row footer-standard">
                    <div class="col-lg-7">
                        <div class="widget text-left">
                            <div class="menu-footer-link-1-container">
                                <ul id="menu-footer-link-1" class="menu p-0">
                                    <li id="menu-item-7314" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-7314">
                                        <a href="{{url('/contact')}}">Contact</a>
                                    </li>
                                    <li id="menu-item-7316" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-7316">
                                        <a href="{{url('/policy')}}">Privacy-Policy</a>
                                    </li>
                                    <li id="menu-item-7118" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-7118">
                                       <a href="{{url('/faq')}}">FAQ</a>
                                   </li>
                                   <!--  <li id="menu-item-7118" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-7118">
                                        <a href="../html/watch-video.html">Watch List</a>
                                    </li> -->
                                     <li id="menu-item-7118" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-7118">
                                        <a href="{{url('/partners')}}">Partners</a>
                                    </li>
                                    <li id="menu-item-7118" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-7118">
                                        <a href="{{url('/careers')}}">Careers</a>
                                    </li>
                                    <li id="menu-item-7118" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-7118">
                                        <a href="{!!asset('public/assets/frontend/MASSTVSponsorshipBrochure.pdf')!!}" target="_blank">Advertisements</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="widget text-left">         
                            <div class="textwidget">
                                <p><small>© 2021 MassTV. All Rights Reserved. All videos and shows on this platform are trademarks of, and all related images and content are the property of, MassTV. Duplication and copy of this is strictly prohibited. All rights reserved.</small></p>
                            </div>
                        </div>                        
                    </div>
                    <div class="col-lg-2 col-md-6 mt-4 mt-lg-0">
                        <h6 class="footer-link-title">
                            Follow Us :
                        </h6>
                        <ul class="info-share"> 
                            <li><a target="_blank" href="https://www.facebook.com/watchmasstv/" target="_blank"><i class="fa fa-facebook"></i></a></li>
                            <li><a target="_blank" href="https://twitter.com/watchmasstv" target="_blank"><i class="fa fa-twitter"></i></a></li>
                            <li><a target="_blank" href="https://www.instagram.com/watchmasstv/"><i class="fa fa-instagram"></i></a></li>
                            <li><a target="_blank" href="#"><i class="fa fa-github"></i></a></li>
                        </ul>

                    </div>
                    <div class="col-lg-3 col-md-6 mt-4 mt-lg-0">
                        <div class="widget text-left">
                            <div class="textwidget">
                                <h6 class="footer-link-title">MassTV</h6>
                                <div class="d-flex align-items-center">
                                    <a class="app-image" href="https://play.google.com/store/apps/details?id=com.desi.original.masstv" target="_blank">
                                        <img src="{!!asset('public/assets/frontend/images/footer/01.jpg')!!}" alt="play-store">
                                    </a><br>
                                    <a class="ml-3 app-image" href="https://apps.apple.com/us/app/masstv/id1547467246" target="_blank"><img src="{!!asset('public/assets/frontend/images/footer/02.jpg')!!}" alt="app-store"></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
        <!-- Address END -->
    </footer>
        <div class="modal fade" id="myModal" role="dialog">
       <div class="modal-dialog modal-dialog-centered" role="document">
       
         <!-- Modal content-->
         <div class="modal-content">
           
           <div class="modal-body">
           <div class="star-rating">
               <div class="thanks-msg">Saved Your Feedback !!!</div>
               
                <h4 style="color:#000; text-align:center;">Rate your Experience</h4>
                
               <div class="star-input">
                   <input type="radio" name="rating" id="rating-5">
                   <label for="rating-5" class="fa fa-star-o"></label> 
                   <input type="radio" name="rating" id="rating-4">
                   <label for="rating-4" class="fa fa-star-o"></label>
                   <input type="radio" name="rating" id="rating-3">
                   <label for="rating-3" class="fa fa-star-o"></label>
                   <input type="radio" name="rating" id="rating-2">
                   <label for="rating-2" class="fa fa-star-o"></label>
                   <input type="radio" name="rating" id="rating-1">
                   <label for="rating-1" class="fa fa-star-o"></label>

                   <!-- Rating Submit Form -->
                   <form>
                        <span class="rating-reaction"></span>
                        <input type="textarea" name="review" placeholder="Review" style="background:#fff; color:#000; margin:20px 0" >
                       <button type="submit" class="submit-rating">Submit</button>
                   </form>
           </div>
         </div>
         
       </div>
     </div>
     
   <style>
      .star-rating form {
          display: block;
      }
      .star-rating .thanks-msg {
          display: none;
          font-size: 20px;
          margin: 40px auto;
          color: #4caf50;
          background-color: rgba(76, 175, 80, 0.1411764705882353);
          padding: 8px 20px;
          border-left: 3px solid #4caf50;
          border-radius: 20px;
      }
      .star-rating input[type=radio] {
          display: none;
      }
      .star-rating {
          margin: 50px auto;
          display: table;
          width: 350px;
      }
      .star-rating label {
          padding: 10px;
          float: right;
          font-size: 44px;
          color: #eee;
      }
      .star-rating input:not(:checked) ~ label:hover,
      .star-rating input:not(:checked) ~ label:hover ~ label {
          color: #ffc107;
      }
      .star-rating input:checked ~ label {
          color: #ffc107;
      }
      .star-rating form .rating-reaction:before {
          width: 100%;
          float: left;
          color: #ffc107;
      }
      .star-rating #rating-1:checked ~ form .rating-reaction:before {
          content: "I hate it";
      }
      .star-rating #rating-2:checked ~ form .rating-reaction:before {
          content: "I don't like it";
      }
      .star-rating #rating-3:checked ~ form .rating-reaction:before {
          content: "It is good";
      }
      .star-rating #rating-4:checked ~ form .rating-reaction:before {
          content: "I like it";
      }
      .star-rating #rating-5:checked ~ form .rating-reaction:before {
          content: "I love it";
      }
      .star-rating input:checked ~ form {
          border-top: 1px solid #ddd;
          width: 100%;
          padding-top: 15px;
          margin-top: 15px;
          display: inline-block;
      }
      .star-rating form .rating-reaction {
          font-size: 24px;
          float: left;
          text-transform: capitalize;
      }
      .star-rating form .submit-rating {
          border: none;
          outline: none;
          background: #48b246;
          color: #fff;
          font-size: 18px;
          border-radius: 4px;
          padding: 5px 15px;
          cursor: pointer;
          float: right;
      }
      form .submit-rating:hover {
          background-color: #333;
      }
   </style>
   <script>
   const btn = document.querySelector(".submit-rating");
   const thanksmsg = document.querySelector(".thanks-msg");
   const starRating = document.querySelector(".star-input");
   // Success msg show/hide
   btn.onclick = () => {
       starRating.style.display = "none";
       thanksmsg.style.display = "table";
       return false;
   };
   </script>
   </div>
      <!-- MainContent End-->
      <!-- back-to-top -->
      <div id="back-to-top">
         <a class="top" href="#top" id="top"> <i class="fa fa-angle-up"></i> </a>
      </div>
      <!-- back-to-top End -->
      <!-- jQuery, Popper JS -->
      <script src="{!!asset('public/assets/frontend/js/jquery-3.4.1.min.js')!!}"></script>
      <script src="{!!asset('public/assets/frontend/js/popper.min.js')!!}"></script>
      <!-- Bootstrap JS -->
      <script src="{!!asset('public/assets/frontend/js/bootstrap.min.js')!!}"></script>
      <!-- Slick JS -->
      <script src="{!!asset('public/assets/frontend/js/slick.min.js')!!}"></script>
      <!-- owl carousel Js -->
      <script src="{!!asset('public/assets/frontend/js/owl.carousel.min.js')!!}"></script>
      <!-- select2 Js -->
      <script src="{!!asset('public/assets/frontend/js/select2.min.js')!!}"></script>
      <!-- Magnific Popup-->
      <script src="{!!asset('public/assets/frontend/js/jquery.magnific-popup.min.js')!!}"></script>
      <!-- Slick Animation-->
      <script src="{!!asset('public/assets/frontend/js/slick-animation.min.js')!!}"></script>
      <!-- Custom JS-->
      <script src="{!!asset('public/assets/frontend/js/custom.js')!!}"></script>
   </body>
</html>