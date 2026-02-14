@extends('layouts.masterweb')

@section('title', 'MassTV')

@section('content')
   <!-- Banner Start -->
  <!--  <div class="video-container iq-main-slider">
      <video class="video d-block" controls loop autoplay>
         <source src="" type="video/mp4">
      </video>
   </div> -->
    <div class="video-container iq-main-slider">
      <video class="video d-block" id="video" autoplay controls loop muted controlsList="nodownload">
         <source src="" id="source" type="video/mp4" controlsList="nodownload">
           <track kind="captions" id="subtitle" src="" srclang="en" label="English" default />
      </video>
   </div>
   <!-- Banner End -->
   <!-- MainContent -->
   <div class="main-content movi">
      <section class="movie-detail container-fluid">
         <div class="row">
            <div class="col-lg-12">
              <?php 
               if(!empty($videos['title'])){
                $title = $videos['title'];
               }else{
                $title = "";
               }

               if(!empty($videos['category'])){
                $category = $videos['category'];
               }else{
                $category = "";
               }

               if(!empty($videos['video_type'])){
                $video_type = $videos['video_type'];
               }else{
                $video_type = "";
               }
             
              ?>
               <div class="trending-info g-border">
                  <h1 class="trending-text big-title text-uppercase mt-0" id="title">{{$title}}</h1>
                  <ul class="p-0 list-inline d-flex align-items-center movie-content">
                     <li class="text-white" id="category">{{$category}}</li>
                     <!--<li class="text-white">Drama</li>-->
                     <!--<li class="text-white">Thriller</li>-->
                  </ul>
                  <div class="d-flex align-items-center text-white text-detail">
                     <span class="badge badge-secondary p-3">13+</span>
                     <span class="ml-3" id="video_type">{{$video_type}}</span>
                     <!--<span class="trending-year">2020</span>-->
                  </div>
                  <!--<div class="d-flex align-items-center series mb-4">-->
                  <!--   <a href="javascript:void();"><img src="images/trending/trending-label.png" class="img-fluid"-->
                  <!--         alt=""></a>-->
                  <!--   <span class="text-gold ml-3">#2 in Series Today</span>-->
                  <!--</div>-->
                  <!--<p class="trending-dec w-100 mb-0">Lorem Ipsum is simply dummy text of the printing and typesetting-->
                  <!--   industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an-->
                  <!--   unknown printer took a galley of type and scrambled it to make a type specimen book. It has-->
                  <!--   survived not only five centuries.</p>-->
                  <!-- <ul class="list-inline p-0 mt-4 share-icons music-play-lists">
                     <li><span><i class="ri-add-line"></i></span></li>
                     <li><span><i class="ri-heart-fill"></i></span></li>
                     <li class="share">
                        <span><i class="ri-share-fill"></i></span>
                        <div class="share-box">
                           <div class="d-flex align-items-center">
                              <a href="#" class="share-ico"><i class="ri-facebook-fill"></i></a>
                              <a href="#" class="share-ico"><i class="ri-twitter-fill"></i></a>
                              <a href="#" class="share-ico"><i class="ri-links-fill"></i></a>
                           </div>
                        </div>
                     </li>
                  </ul> -->
               </div>
            </div>
         </div>
      </section>
          <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
     <script>
     $( document ).ready(function() {
       
     $.ajax({
      method: 'get',
      url:'https://masstv.app/livetvs', //path to function
      contentType: false,
     cache: false,
     processData: false,
      success:function(data){
        console.log(data);
       if(data.video_type == 'ad_video'){
        var video = document.getElementById('video');
        var source = document.getElementById('source');
        var subtitle = document.getElementById('subtitle');
        
        source.setAttribute('src', data.source);
        subtitle.setAttribute('src', data.srt);
        document.getElementById("title").innerHTML = data.title;
        document.getElementById("category").innerHTML = data.category;
        document.getElementById("video_type").innerHTML = data.video_type;
        
         video.load();
        // video.play();
        updateDiv();
       }else{
         var video = document.getElementById('video');
        var source = document.getElementById('source');
        var subtitle = document.getElementById('subtitle');
        
        source.setAttribute('src', data.source);
        subtitle.setAttribute('src', data.srt);
         document.getElementById("title").innerHTML = data.title;
        document.getElementById("category").innerHTML = data.category;
        document.getElementById("video_type").innerHTML = data.video_type;
        
         video.load();
        // video.play();  
       }
      }
    });
    });
    
    function updateDiv(){
         setInterval(function(){ 
             $.ajax({
              method: 'get',
              url:'https://masstv.app/livetvs', //path to function
              contentType: false,
           cache: false,
           processData: false,
              success:function(data){
               // console.log(data);
                var video = document.getElementById('video');
                var source = document.getElementById('source');
                var subtitle = document.getElementById('subtitle');
                
                source.setAttribute('src', data.source);
                subtitle.setAttribute('src', data.srt);
                 document.getElementById("title").innerHTML = data.title;
        document.getElementById("category").innerHTML = data.category;
        document.getElementById("video_type").innerHTML = data.video_type;
                
                 video.load();
        // video.play();
              }
              });  
         }, 270000);
    }
  </script>
   </div>
  @endsection