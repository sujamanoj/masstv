<!DOCTYPE html>
<html lang="en">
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
	<div id="header"></div>
	<div div class="container-fluid">
			<div class="row">
				<h1>Contact Form</h1>
<div class="wpcf7" id="wpcf7-f156-p143-o1 formwrap">
    <form action="{{ url('submitcontactdata') }}" method="post" enctype="multipart/form-data">
        @csrf
        <!--<div style="display: none;">-->
        <!--    <input type="hidden" name="_wpcf7" value="156">-->
        <!--    <input type="hidden" name="_wpcf7_version" value="3.7.2">-->
        <!--    <input type="hidden" name="_wpcf7_locale" value="en_US">-->
        <!--    <input type="hidden" name="_wpcf7_unit_tag" value="wpcf7-f156-p143-o1">-->
        <!--    <input type="hidden" name="_wpnonce" value="d1da331d93">-->
        <!--</div>-->
        <p>
           <span class="wpcf7-form-control-wrap Name">
             <input type="text" name="name" value="" size="40" class="nameinput wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false" placeholder="Name" required>
          </span>
          <span class="wpcf7-form-control-wrap Email">
            <input type="email" name="email"  size="40" class="emailinput wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-required wpcf7-validates-as-email" aria-required="true" aria-invalid="false" placeholder="Email" required>
          </span>
          <span class="wpcf7-form-control-wrap Subject flat">
            <select name="subject" class="indent wpcf7-form-control wpcf7-select wpcf7-validates-as-required" aria-required="true" aria-invalid="false" required>
              <option selected disabled>Please select subject</option>
              <option value="General">General</option>
              <option value="Booking">Booking</option>
            </select>
          </span>
          <span class="wpcf7-form-control-wrap Message">
            <textarea name="message" cols="40" rows="10" class="wpcf7-form-control wpcf7-textarea" aria-invalid="false" placeholder="Message" required></textarea>
          </span>
          <input type="submit" value="Send" class="wpcf7-form-control wpcf7-submit btn">
          <img class="ajax-loader" src="http://www.jordancundiff.com/wp-content/plugins/contact-form-7/images/ajax-loader.gif" alt="Sending ..." style="visibility: hidden;">
      </p>
      <div class="wpcf7-response-output wpcf7-display-none">
      </div>
  </form>
</div>





			</div>	
		</div>
	</div>

		<div class="contact_section_4" style="margin-top:0">
    	<div class="container">
    		<div class="contact_product">
    			<div class="row">
    				<div class="col-sm-6 col-md-6 col-lg-6">
    					<h4 style="font-family: 'Roboto';">Follow us on Social Media</h4>
						<hr>
						<span style="margin:0;padding:0; 
    font-size: 18px;">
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
    				<div class="col-sm-3 col-md-3 col-lg-3" >
						
						<h4 style="font-family: 'Roboto';"><strong>Quick Links</strong></h4>
						<hr><div class="menu">
							
							<div class="row">
							<div class="col-sm-6 col-md-6 col-lg-6">
							<ul>
								<li><a href="{{ url('/')}}">Home</a></li>
								<li><a href="#">Sponsors</a></li>
								<!-- <li><a href="#About us">About Us</a></li> -->
							</ul>
							</div>
							<div class="col-sm-6 col-md-6 col-lg-6">
							<ul>
								<!-- <li><a href="#Team"> Team</a></li> -->
								<!-- <li><a href="#FAQ"> FAQ</a></li> -->
								<!-- <li><a href="#Gallery"> Gallery</a></li> -->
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
 
</body>
</html>



<style>
@import url(https://fonts.googleapis.com/css?family=Source+Sans+Pro);
body {
	  background:#4a4d49;
  	-webkit-background-size: cover;
	  -moz-background-size: cover;
	  -o-background-size: cover;
	  background-size: cover;
    padding-top: 0px;
}

h1 {
   color: #fff; 
   text-shadow: 1px 1px 0 rgba(0,0,0,0.4);
   padding-top: 30px;
   font-size: 100px; 
   font-weight: 700;
   text-align: center;
   font-family: 'Source Sans Pro', sans-serif;
   margin: 0px;
}

form {
    margin-left:auto;
    margin-right:auto;
    width: 965px;
    height: 500px;
    padding:30px;
    -moz-border-radius: 10px;
    -webkit-border-radius: 10px;
    border-radius: 10px;
    -moz-background-clip: padding;
    -webkit-background-clip: padding-box;
    background-clip: padding-box; 
    overflow: hidden; 
}

textarea{
	  background: rgba(0, 0, 0, 0.4); 
    width: 100%;
    height: 110px;
    border: none;
    -moz-border-radius: 10px;
    -webkit-border-radius: 10px;
    border-radius: 10px;
    -moz-background-clip: padding;
    -webkit-background-clip: padding-box;
    background-clip: padding-box; 
    display: block;
    font-family: 'Source Sans Pro', sans-serif;
    font-size: 18px;
    color: #fff;
    padding-left: 45px;
    padding-right: 20px;
    padding-top: 12px;
    margin-bottom: 20px;
    overflow: hidden;
}

select {
    width: 960px;
    height: 48px;
    line-height: 1.5;
    font-size: 1.4em;
    border: none;
    border-radius: 10px;
    -webkit-border-radius: 10px;
    -mox-border-radius: 10px;
    color: #fff;
    display: block;
    background: transparent;
    background-color: rgba(0,0,0,.4);
    margin-bottom: 20px;
    display: block;
    font-family: 'Source Sans Pro', sans-serif;
    font-size: 18px;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
}

.nameinput, .emailinput {
    width: 100%;
    height: 48px;
    border: none;
    -moz-border-radius: 10px;
    -webkit-border-radius: 10px;
    border-radius: 10px;
    -moz-background-clip: padding;
    -webkit-background-clip: padding-box;
    background-clip: padding-box; 
    display: block;
    font-family: 'Source Sans Pro', sans-serif;
    font-size: 18px;
    color: #fff;
    padding-left: 20px;
    padding-right: 20px;
    margin-bottom: 20px;
}

input[type=submit] {
    cursor: pointer;
}

input.nameinput {
	  background: rgba(0, 0, 0, 0.4); 
	  padding-left: 45px;
}

input.emailinput {
	  background: rgba(0, 0, 0, 0.4);
	  padding-left: 45px;
}

input.message {
	  background: rgba(0, 0, 0, 0.4);
	  padding-left: 45px;
}

select.indent {
	  padding-left: 45px;
    cursor: pointer;
}

::-webkit-input-placeholder {
	  color: #fff;
}

:-moz-placeholder{ 
    color: #fff; 
}

::-moz-placeholder {
    color: #fff;
}

:-ms-input-placeholder {  
	  color: #fff; 
}

input:focus, textarea:focus { 
	  background-color: rgba(0, 0, 0, 0.2);
    -moz-box-shadow: 0 0 5px 1px rgba(255,255,255,.5);
    -webkit-box-shadow: 0 0 5px 1px rgba(255,255,255,.5);
    box-shadow: 0 0 5px 1px rgba(255,255,255,.5);
	  overflow: hidden; 
}

.btn {
	border: none;
	font-family: 'Source Sans Pro', sans-serif;
  font-size: 18px;
  width: 200px;
  height: 48px;
	color: #000;
	background: #fff;
	cursor: pointer;
	display: inline-block;
	font-weight: 700;
	position: relative;
  outline: none;
  box-shadow: 0 6px #cecece;
  border-radius: 5px;
  float: right;
  margin-right: 6px;
}

.btn:hover {
	background: #fff;
  outline: none;
  box-shadow: 0 4px #cecece;
	top: 2px;
}

.btn:active {
	background: #fff;
  outline: none;
  box-shadow: 0 0 #cecece;
	top: 6px;
}

.flat {
	border: none;
	cursor: pointer;
	display: inline-block;
	outline: none;
  position: relative;
	-webkit-transition: all 0.3s;
	-moz-transition: all 0.3s;
	transition: all 0.3s;
}


.flat:before {
	position: absolute;
	height: 100%;
	left: 0;
	top: 0;
	line-height: 3;
	font-size: 140%;
	width: 60px;
}


.flat {
   width: 960px !important;
   height: 48px;
   overflow: hidden;
   margin-bottom: 20px;
   background: url(http://www.jordancundiff.com/wp-content/uploads/2014/03/icon-dropdown.png) no-repeat right;
   }

@media only screen and ( min-width: 768px ) and ( max-width: 1035px ) {
  h1 { font-size: 80px; }
  form { width: 736px !important; }
    #wpcf7-f156-p143-o1\20 formwrap > form > p > span.wpcf7-form-control-wrap.Subject.flat > select, #wpcf7-f156-p143-o1\20 formwrap > form > p > span.wpcf7-form-control-wrap.Subject.flat { width: 731px !important; }
    .nameinput, .emailinput, #wpcf7-f156-p143-o1\20 formwrap > form > p > span.wpcf7-form-control-wrap.Message > textarea { width: 666px !important; }
}

@media only screen and ( max-width: 804px ) {
    h1 { font-size: 50px; }
  form { width: 450px !important; }
   #wpcf7-f156-p143-o1\20 formwrap > form > p > span.wpcf7-form-control-wrap.Subject.flat > select, #wpcf7-f156-p143-o1\20 formwrap > form > p > span.wpcf7-form-control-wrap.Subject.flat { width: 445px !important; }
    .nameinput, .emailinput, #wpcf7-f156-p143-o1\20 formwrap > form > p > span.wpcf7-form-control-wrap.Message > textarea { width: 380px !important; }
}

@media only screen and ( max-width: 517px ) {
     h1 { font-size: 30px; }
  form { width: 295px !important; }
  #wpcf7-f156-p143-o1\20 formwrap > form > p > span.wpcf7-form-control-wrap.Subject.flat > select, #wpcf7-f156-p143-o1\20 formwrap > form > p > span.wpcf7-form-control-wrap.Subject.flat { width: 290px !important; }
    .nameinput, .emailinput, #wpcf7-f156-p143-o1\20 formwrap > form > p > span.wpcf7-form-control-wrap.Message > textarea { width: 225px !important; }
  .btn { width: 110px; }
}
</style>