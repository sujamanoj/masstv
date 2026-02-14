<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="{!!asset('public/assets/new_web/style.css')!!}">
<link rel="preconnect" href="https://fonts.gstatic.com">
<!-- CSS only -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.css" rel="stylesheet"/>
<link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
<link href="https://fonts.googleapis.com/css2?family=Passion+One:wght@400;700&family=Roboto:wght@100;400;500;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Passion+One:wght@400;700&display=swap" rel="stylesheet">
    <script src="{!!asset('public/assets/new/js/jquery.js')!!}"></script> 
     <script> 
     $(function(){
       $("#header").load("resources/views/website/header.blade.php"); 
     });
     </script> 
</head>
<body>
	<div id="header">
	 
  
	</div>
	<div class="slideshow-container">
	    <?php foreach($banner as $val){ ?>
		<div class="mySlides fade" style="background:linear-gradient(to right,#000000, #00000000),url(images/{{$val->banner_image}});">
		  <div class="text">
			<h1 class="bannertxt">
				Block Buster <span class="stroke">Series</span>
			</h1>
			<button class="play-btn">Watch Movie</button>
			<button class="play-btnw">Playlist</button>
		  </div>
		</div>

		<!--<div class="mySlides fade" style="background:linear-gradient(to right,#000000, #00000000),url({!!asset('public/assets/new_web/img/img3.jpg')!!});">-->
		<!--	<div class="text">-->
		<!--	<h1 class="bannertxt">-->
		<!--		Block Buster Series-->
		<!--	</h1>-->
		<!--	<button class="play-btn">Watch Movie</button>-->
		<!--	<button class="play-btnw">Playlist</button>-->
		<!--  </div>-->
		<!--</div>-->

		<!--<div class="mySlides fade" style="background:linear-gradient(to right,#000000, #00000000),url({!!asset('public/assets/new_web/img/img1.jpg')!!});">-->
		<!--	<div class="text">-->
		<!--	<h1 class="bannertxt">-->
		<!--		Block Buster Series-->
		<!--	</h1>-->
		<!--	<button class="play-btn">Watch Movie</button>-->
		<!--	<button class="play-btnw">Playlist</button>-->
		<!--  </div>-->
		<!--</div>-->

		<a class="prev" onclick="plusSlides(-1)">&#10094;</a>
		<a class="next" onclick="plusSlides(1)">&#10095;</a>
     <?php } ?>
	</div>
	
	<div class="dark">
		<div class="container ">
			<div class="row ">
				<div class="col-sm-12">
					<h1 class="headtitle wht">Popular Movies to Watch Now</h1>
					<h3 class="subtitle">Most watched movies by days</h3>
				</div>
			</div>	
		</div>
		<div class="spacer-20"></div>
		<div class="container">
			<div class="row">
				<div class="col-lg-3">
					<div class="category-thumb">
						<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
						<div class="category-content">
						  
						  <h3 class="name">Thinking You</h3>
						  <div class="ply-btn"><a href="#">+</a></div>
						  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
						<!-- end category-content --> 
					</div>
				</div>
				
				<div class="col-lg-3">
					<div class="category-thumb">
						<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
						<div class="category-content">
						  
						  <h3 class="name">Thinking You</h3>
						  <div class="ply-btn"><a href="#">+</a></div>
						  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
						<!-- end category-content --> 
					</div>
				</div>
				<div class="col-lg-3">
					<div class="category-thumb">
						<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
						<div class="category-content">
						  
						  <h3 class="name">Thinking You</h3>
						  <div class="ply-btn"><a href="#">+</a></div>
						  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
						<!-- end category-content --> 
					</div>
				</div>
				<div class="col-lg-3">
					<div class="category-thumb">
						<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
						<div class="category-content">
						  
						  <h3 class="name">Thinking You</h3>
						  <div class="ply-btn"><a href="#">+</a></div>
						  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
						<!-- end category-content --> 
					</div>
				</div>
			</div>
			<div class="spacer-10"></div>
			<div class="row">
				<div class="center">
					<button class="play-btn"> Browse All Movies </button> 	
				</div>
				
			</div>
		</div>
	</div>
	<div class="container-fluid">		
		<div class="spacer-20"></div>
		<div class="row">
			<div class="col-lg-12">			
				<div class="tab">
				  <button class="tablinks" onclick="openCity(event, 'tab1')">Today</button>
				  <button class="tablinks" onclick="openCity(event, 'tab2')">This Week</button>
				  <button class="tablinks" onclick="openCity(event, 'tab3')">Last 30days</button>
				</div>
			</div>
			<div class="spacer-10"></div>
			<div class="col-lg-9">
				<div id="tab1" class="tabcontent">
				  <div class="row">
					<div class="col-lg-3">
						<div class="category-thumb">
							<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
							<div class="category-content">
							  
							  <h3 class="name">Thinking You</h3>
							  <div class="ply-btn"><a href="#">+</a></div>
							  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
							<!-- end category-content --> 
						</div>
					</div>
					
					<div class="col-lg-3">
						<div class="category-thumb">
							<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
							<div class="category-content">
							  
							  <h3 class="name">Thinking You</h3>
							  <div class="ply-btn"><a href="#">+</a></div>
							  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
							<!-- end category-content --> 
						</div>
					</div>
					<div class="col-lg-3">
						<div class="category-thumb">
							<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
							<div class="category-content">
							  
							  <h3 class="name">Thinking You</h3>
							  <div class="ply-btn"><a href="#">+</a></div>
							  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
							<!-- end category-content --> 
						</div>
					</div>
					<div class="col-lg-3">
						<div class="category-thumb">
							<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
							<div class="category-content">
							  
							  <h3 class="name">Thinking You</h3>
							  <div class="ply-btn"><a href="#">+</a></div>
							  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
							<!-- end category-content --> 
						</div>
					</div>
				  </div>
				</div>

				<div id="tab2" class="tabcontent">
					<div class="row">
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box3.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box3.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box3.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box3.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
					</div>
				</div>

				<div id="tab3" class="tabcontent">
					<div class="row">
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box02.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box02.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box02.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box02.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
					</div>
				</div>			
			</div>
			
			<div class="col-lg-3">
				<div class="mid">
				<hr style="border:1px solid #555; width:20%;">
				<h1 class="heading ">
					Action & Drama Movies
				</h1>
				<h3 class="subtitle brdbtm">Most Watched Movies By days </h3>
				<button class="res-btn">View All ></button>
				</div>
			</div>
		</div>
			
		<div class="spacer-30"></div>
	</div>
	<div class="container-fluid dark">	
		<div class="row">
			<div class="col-lg-12">			
				<div class="tab">
				  <button class="tablinks">Today</button>
				  <button class="tablinks">This Week</button>
				  <button class="tablinks">Last 30days</button>
				</div>
			</div>
			<div class="spacer-10"></div>
						
			
			<div class="col-lg-9">
				
				<div id="tab1b">
				  <div class="row">
					<div class="col-lg-3">
						<div class="category-thumb">
							<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
							<div class="category-content">
							  
							  <h3 class="name">Thinking You</h3>
							  <div class="ply-btn"><a href="#">+</a></div>
							  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
							<!-- end category-content --> 
						</div>
					</div>
					
					<div class="col-lg-3">
						<div class="category-thumb">
							<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
							<div class="category-content">
							  
							  <h3 class="name">Thinking You</h3>
							  <div class="ply-btn"><a href="#">+</a></div>
							  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
							<!-- end category-content --> 
						</div>
					</div>
					<div class="col-lg-3">
						<div class="category-thumb">
							<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
							<div class="category-content">
							  
							  <h3 class="name">Thinking You</h3>
							  <div class="ply-btn"><a href="#">+</a></div>
							  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
							<!-- end category-content --> 
						</div>
					</div>
					<div class="col-lg-3">
						<div class="category-thumb">
							<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
							<div class="category-content">
							  
							  <h3 class="name">Thinking You</h3>
							  <div class="ply-btn"><a href="#">+</a></div>
							  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
							<!-- end category-content --> 
						</div>
					</div>
				  </div>
				</div>

				<div id="tab2b" class="tabcontent">
					<div class="row">
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box3.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box3.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box3.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box3.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
					</div>
				</div>

				<div id="tab3b" class="tabcontent">
					<div class="row">
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box3.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box02.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box02.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box02.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
					</div>
				</div>			
			</div>
			<div class="col-lg-3">
				<div class="mid">
				<hr style="border:1px solid #555; width:20%;">
				<h1 class="heading ">
					Romantic For Valentine Day
				</h1>
				<h3 class="subtitle brdbtm">Most Watched Movies By days </h3>
				<button class="res-btn">View All ></button>
				</div>
			</div>
		</div>
		
		<div class="spacer-30"></div>
	</div>
	
	<div class="container-fluid">
		
		<div class="spacer-30"></div>
		<div class="row">
			<div class="col-lg-12">			
				<div class="tab">
				  <button class="tablinks">Today</button>
				  <button class="tablinks">This Week</button>
				  <button class="tablinks">Last 30days</button>
				</div>
			</div>
			<div class="spacer-10"></div>
						
			
			<div class="col-lg-9">
				
				<div id="tab1b">
				  <div class="row">
					<div class="col-lg-3">
						<div class="category-thumb">
							<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
							<div class="category-content">
							  
							  <h3 class="name">Thinking You</h3>
							  <div class="ply-btn"><a href="#">+</a></div>
							  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
							<!-- end category-content --> 
						</div>
					</div>
					
					<div class="col-lg-3">
						<div class="category-thumb">
							<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
							<div class="category-content">
							  
							  <h3 class="name">Thinking You</h3>
							  <div class="ply-btn"><a href="#">+</a></div>
							  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
							<!-- end category-content --> 
						</div>
					</div>
					<div class="col-lg-3">
						<div class="category-thumb">
							<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
							<div class="category-content">
							  
							  <h3 class="name">Thinking You</h3>
							  <div class="ply-btn"><a href="#">+</a></div>
							  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
							<!-- end category-content --> 
						</div>
					</div>
					<div class="col-lg-3">
						<div class="category-thumb">
							<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
							<div class="category-content">
							  
							  <h3 class="name">Thinking You</h3>
							  <div class="ply-btn"><a href="#">+</a></div>
							  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
							<!-- end category-content --> 
						</div>
					</div>
				  </div>
				</div>

				<div id="tab2b" class="tabcontent">
					<div class="row">
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box3.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box3.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box3.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box3.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
					</div>
				</div>

				<div id="tab3b" class="tabcontent">
					<div class="row">
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box02.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box02.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box02.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box02.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
					</div>
				</div>			
			</div>
			<div class="col-lg-3">
				<div class="mid">
				<hr style="border:1px solid #555; width:20%;">
				<h1 class="heading ">
					Funniest Comedy Movies of 2018
				</h1>
				<h3 class="subtitle brdbtm">Most Watched Movies By days </h3>
				<button class="res-btn">View All ></button>
				</div>
			</div>
		</div>
		
		<div class="spacer-30"></div>
	</div>
	<div class="container-fluid session">
		<div class="row">
			<div class="spacer-10"></div>
			<div class="col-sm-12">
				<center><p class="subtitle">Most Watched Movies By days </p><h1 class="headtitle">Series For You</h1></center>
				<img src="{!!asset('public/assets/new_web/img/ser1.jpg')!!}" width="100%" height="500vh" style="object-fit:cover;">
				<div id="owl-demo">              
					  <div class="item"><img src="{!!asset('public/assets/new_web/img/ser1.jpg')!!}" alt="Owl Image"></div>
					  <div class="item"><img src="{!!asset('public/assets/new_web/img/ser2.jpg')!!}" alt="Owl Image"></div>
					  <div class="item"><img src="{!!asset('public/assets/new_web/img/ser3.jpg')!!}" alt="Owl Image"></div>
					  <div class="item"><img src="{!!asset('public/assets/new_web/img/ser1.jpg')!!}" alt="Owl Image"></div>
					  <div class="item"><img src="{!!asset('public/assets/new_web/img/ser3.jpg')!!}" alt="Owl Image"></div>
					  <div class="item"><img src="{!!asset('public/assets/new_web/img/ser2.jpg')!!}" alt="Owl Image"></div>
				</div>
    
			</div>
			</div>
			
			<div class="center" style="padding:20px 40px;">
				<div class="row">
				<div class="col-sm-4" >
					<i class="fa fa-plus"></i>
					<p>My List</p>
				</div>			
				<div class="col-sm-4" >
					<button class="plybtn"><i class="fa fa-play"></i> Play</button>
					
				</div>		
					
				<div class="col-sm-4" >
					<i class="fa fa-info"></i>
					<p>Info</p>
				</div>
				</div>
			</div>
					
		</div>
	<div class="container-fluid dark">	
		<div class="row">
			<div class="col-lg-12">			
				<div class="tab">
				  <button class="tablinks">Today</button>
				  <button class="tablinks">This Week</button>
				  <button class="tablinks">Last 30days</button>
				</div>
			</div>
			<div class="spacer-10"></div>
						
			
			<div class="col-lg-9">
				
				<div id="tab1b">
				  <div class="row">
					<div class="col-lg-3">
						<div class="category-thumb">
							<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
							<div class="category-content">
							  
							  <h3 class="name">Thinking You</h3>
							  <div class="ply-btn"><a href="#">+</a></div>
							  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
							<!-- end category-content --> 
						</div>
					</div>
					
					<div class="col-lg-3">
						<div class="category-thumb">
							<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
							<div class="category-content">
							  
							  <h3 class="name">Thinking You</h3>
							  <div class="ply-btn"><a href="#">+</a></div>
							  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
							<!-- end category-content --> 
						</div>
					</div>
					<div class="col-lg-3">
						<div class="category-thumb">
							<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
							<div class="category-content">
							  
							  <h3 class="name">Thinking You</h3>
							  <div class="ply-btn"><a href="#">+</a></div>
							  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
							<!-- end category-content --> 
						</div>
					</div>
					<div class="col-lg-3">
						<div class="category-thumb">
							<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
							<div class="category-content">
							  
							  <h3 class="name">Thinking You</h3>
							  <div class="ply-btn"><a href="#">+</a></div>
							  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
							<!-- end category-content --> 
						</div>
					</div>
				  </div>
				</div>

				<div id="tab2b" class="tabcontent">
					<div class="row">
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box3.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box3.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box3.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box3.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
					</div>
				</div>

				<div id="tab3b" class="tabcontent">
					<div class="row">
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
						<div class="col-lg-3">
							<div class="category-thumb">
								<figure class="category-image"> <img src="{!!asset('public/assets/new_web/img/box01.jpg')!!}" alt="Image"> </figure>
								<div class="category-content">
								  
								  <h3 class="name">Thinking You</h3>
								  <div class="ply-btn"><a href="#">+</a></div>
								  <small class="details">SEASON 1 <span>-</span> 2020</small> </div>
								<!-- end category-content --> 
							</div>
						</div>
					</div>
				</div>			
			</div>
			<div class="col-lg-3">
				<div class="mid">
				<hr style="border:1px solid #555; width:20%;">
				<h1 class="heading ">
					Popular TV Series

				<h3 class="subtitle brdbtm">Most Watched Movies By days </h3>
				<button class="res-btn">Right Now ></button>
				</div>
			</div>
		</div>
		<div class="spacer-20"></div>
	</div>
	<div class="contact_section_4" style="margin-top:0">
    	<div class="container">
    		<div class="contact_product">
    			<div class="row">
    				<div class="col-sm-3 col-md-3 col-lg-3">
    					<h4 style="font-family: 'Roboto';">Follow us</h4>
						<hr>
						<span style="margin:0;padding:0;font-size: 18px;">
						  <div class="footer-social-icons social-label" >
                <ul id="menu-footer-social-menu" class="social-icons"><li class="menu-item menu-item-type-custom menu-item-object-custom social-media-item social-media-item-5164"><a title="
                                    " href="https://www.facebook.com/watchmasstv/" target="_blank" class="footer-social-icon"><span class="fa-stack"><i class="fas fa-circle fa-stack-2x"></i><i class="fa fa-facebook social-media-item__icon fa-stack-1x fa-inverse" aria-hidden="true"></i> </span><span class="social-media-item__title">Facebook</span></a></li>
            <li class="menu-item menu-item-type-custom menu-item-object-custom social-media-item social-media-item-5165"><a title="
                                    " href="https://twitter.com/WatchMasstv" target="_blank" class="footer-social-icon"><span class="fa-stack"><i class="fas fa-circle fa-stack-2x"></i><i class="fa fa-twitter social-media-item__icon fa-stack-1x fa-inverse" aria-hidden="true"></i> </span><span class="social-media-item__title">Twitter</span></a></li>
           
            <li class="menu-item menu-item-type-custom menu-item-object-custom social-media-item social-media-item-5167"><a title="
                                    " href="https://www.tiktok.com/@watchmasstv?lang=en&tab=Content&type=webapp&is_copy_url=1&is_from_webapp=v3" class="footer-social-icon"><span class="fa-stack"><i class="fas fa-circle fa-stack-2x"></i><i class="fab fa-tiktok social-media-item__icon fa-stack-1x fa-inverse" aria-hidden="true"></i> </span><span class="social-media-item__title">Tiktok</span></a></li>
            <li class="menu-item menu-item-type-custom menu-item-object-custom social-media-item social-media-item-5168"><a title="
                                    " href="https://www.instagram.com/watch_mass/" class="footer-social-icon"><span class="fa-stack"><i class="fas fa-circle fa-stack-2x"></i><i class="fa fa-instagram social-media-item__icon fa-stack-1x fa-inverse" aria-hidden="true"></i> </span><span class="social-media-item__title">Instagram</span></a></li>
           <li class="menu-item menu-item-type-custom menu-item-object-custom social-media-item social-media-item-5168"><a title="
                                    " href="https://www.youtube.com/channel/UCdOM3cS_F9QvHIaTKZ7MP8Q" class="footer-social-icon"><span class="fa-stack"><i class="fas fa-circle fa-stack-2x"></i><i class="fa fa-youtube social-media-item__icon fa-stack-1x fa-inverse" aria-hidden="true"></i> </span><span class="social-media-item__title">Youtube</span></a></li>
                </ul>
            </div>
						</span><br/>
    				</div>
    				<div class="col-sm-3 col-md-3 col-lg-3">
    					<h4 style="font-family:'Roboto';"> <strong>Download our apps</strong></h4>
						<hr>
						<div class="menu">
						<ul>
								<li><a href="https://apps.apple.com/us/app/masstv/id1547467246#?platform=iphone" target="_blank"><img src="https://masstv.app/public/assets/app-store-png-logo-33116.png" width="200" height="100"></a></li>
								<li><a href="https://play.google.com/store/apps/details?id=com.desi.original.masstv&showAllReviews=true" target="_blank"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img src="https://masstv.app/public/assets/google-play-badge-128x128.png" width="100" height="100"></a></li>
								
							</ul>
						</div> 
					</div>
    				<div class="col-sm-3 col-md-3 col-lg-3" >
						
						<h4 style="font-family: 'Roboto';"><strong>Quick Links</strong></h4>
						<hr><div class="menu">
							
							<div class="row">
							<div class="col-sm-6 col-md-6 col-lg-6">
							<ul>
								<li><a href="{{url('/')}}">Home</a></li>
								<li><a href="https://masstv.app/public/assets/MASSTVSponsorshipBrochure.pdf" target="_blank">Sponsors</a></li>
								<!-- <li><a href="#About us">About Us</a></li> -->
							</ul>
							</div>
							<div class="col-sm-6 col-md-6 col-lg-6">
							<ul>
								<!-- <li><a href="#Team">Team</a></li>
								<li><a href="#FAQ"> FAQ</a></li>
								<li><a href="#Gallery"> Gallery</a></li> -->
							</ul>
							</div>
							</div>
						</div>	
    				</div>
    				<div class="col-sm-3 col-md-3 col-lg-3">
    					<h4 style="font-family:'Roboto';"> <strong>Policies</strong></h4>
						<hr><div class="menu">
						<ul>
								<li><a href="{{ url('policy')}}"> Privacy Policies</a></li>
								<li><a href="#"> Terms and Agreement</a></li>
								<!-- <li><a href="#"> Legal Notice</a></li> -->
							</ul>
						</div>
					</div>						
    				</div>
    			</div>
    		</div>
    		
    	</div>

<script>
    $(document).ready(function() {
     
      $("#owl-demo").owlCarousel({
     
          autoPlay: 3000, //Set AutoPlay to 3 seconds
     
          items : 4,
          itemsDesktop : [1199,3],
          itemsDesktopSmall : [979,3]
     
      });
     
    });

var slideIndex = 1;
showSlides(slideIndex);

function plusSlides(n) {
  showSlides(slideIndex += n);
}

function currentSlide(n) {
  showSlides(slideIndex = n);
}

function showSlides(n) {
  var i;
  var slides = document.getElementsByClassName("mySlides");
  var dots = document.getElementsByClassName("dot");
  if (n > slides.length) {slideIndex = 1}    
  if (n < 1) {slideIndex = slides.length}
  for (i = 0; i < slides.length; i++) {
      slides[i].style.display = "none";  
  }
  for (i = 0; i < dots.length; i++) {
      dots[i].className = dots[i].className.replace(" active", "");
  }
  slides[slideIndex-1].style.display = "block";  
  dots[slideIndex-1].className += " active";
}
</script>
<script>
function openCity(evt, cityName) {
  var i, tabcontent, tablinks;
  tabcontent = document.getElementsByClassName("tabcontent");
  for (i = 0; i < tabcontent.length; i++) {
    tabcontent[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("tablinks");
  for (i = 0; i < tablinks.length; i++) {
    tablinks[i].className = tablinks[i].className.replace(" active", "");
  }
  document.getElementById(cityName).style.display = "block";
  evt.currentTarget.className += " active";
}
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.js"></script> 
</body>
</html> 

