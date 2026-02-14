@extends('layouts.masterweb')

@section('title', 'MassTV')

@section('content')
   <!-- Banner Start -->
   <link href="https://vjs.zencdn.net/7.15.4/video-js.css" rel="stylesheet" />
 <style>
       .container {
          width: 100%;
          height: 100vh;
        }
        
        /* Show the controls (hidden at the start by default) */
        .video-js .vjs-control-bar { 
          display: -webkit-box;
          display: -webkit-flex;
          display: -ms-flexbox;
          display: flex;
        }
        
       
        
 
    </style>    
   <div class="video-container iq-main-slider"><br/><br/><br/><br/><br/><br/>
     
        
  
  <!--<video id="my_video_1" class="video-js vjs-default-skin vjs-big-play-centered vjs-fluid" width="auto" height="auto"-->
  <!--    autoplay controls preload="auto" poster='http://tec24.in/androidtv/public/assets/frontend/images/logo_new.png'-->
  <!--    data-setup="{}">-->
  <!--  <source src="https://d2nfrvttd6pt2.cloudfront.net/stream/index.m3u8" type='application/x-mpegURL' />-->
    <!--<source src="https://vjs.zencdn.net/v/oceans.webm" type='video/webm' />-->
  <!--</video>-->
  <div class="container">
  <video id="video" class="video-js vjs-default-skin vjs-fill"  
        width="100%" height="100%"
        autoplay controls preload="metadata"
        data-setup='{}'>
    
    <source src="https://d2nfrvttd6pt2.cloudfront.net/stream/index.m3u8" type='application/x-mpegURL' />
 </video>
</div>
  
  
   </div>
   
   <!-- Banner End -->
   <script src="https://vjs.zencdn.net/7.15.4/video.min.js"></script>
   <script>
       var player = videojs('video');
   </script>
  @endsection