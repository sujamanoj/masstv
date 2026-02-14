<div class="wrapper">
  <header>
     
     <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat:400,700,900">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style type="text/css">
      html,
body,
.wrapper {
  height: 100%;
}

html,
body {
  padding: 0;
  margin: 0;
}

body {
  font: 1rem / 1.516 'Montserrat', Arial, sans-serif;
}

.wrapper {
  position: relative;
  background: url(https://source.unsplash.com/vZlTg_McCDo/1920x1080) no-repeat center center / cover;
  
  // Dark overlay
  &:before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(33, 33, 33, .25);
  }
}

header,
.content,
footer {
  position: absolute;
}

header,
footer {
  width: 100%;
}

header {
  top: 0;
  text-align: center;
}

.header__logo {
  max-width: 65px;
  fill: #fff;
}

.content {
  top: 50%;
  left: 50%;
  text-align: center;
  color: #fff;
  transform: translate(-50%, -50%);
  
  h1 {
    margin-top: 0;
  }
  
  form {
    margin: auto;
    display: table;
  }
  
  input {
    float: left;
    font-size: 16px;
    border: 1px solid #fff;
  }
  
  input[type=email] {
    padding: 12px;
    background: #fff;
    border-top-left-radius: 4px;
    border-bottom-left-radius: 4px;
  }
  
  input[type=submit] {
    padding: 12px 24px;
    color: #fff;
    background: transparent;
    border-top-right-radius: 4px;
    border-bottom-right-radius: 4px;
    cursor: pointer;
    transition: all .235s ease-in-out;
    
    &:hover {
      color: #212121;
      background: #fff;
    }
  }
}

.countdown {
  margin: auto;
  display: table;
  font-size: 28px;
  font-weight: 500;
  
  > div {
    float: left;
    min-width: 80px;
  }
  
  span {
    position: relative;
    display: block;
    font-size: 16px;
    text-align: center;
    
    &:before {
      content: '';
      position: absolute;
      top: -2px;
      right: 0;
      left: 0;
      margin-right: auto;
      margin-left: auto;
      width: 20px;
      height: 1px;
      background: #fff;
    }
  }
}

footer {
  padding-bottom: 12px;
  bottom: 0;
}

.footer__links {
  text-align: center;
  list-style-type: none;
  
  li {
    display: inline-block;
    
    &:nth-of-type(n+2) {
      margin-left: 12px;
    }
  }
  
  a {
    padding: 8px 0;
    display: block;
    width: 41px;
    text-align: center;
    color: #fff;
    border: 1px solid;
    border-radius: 50%;
    transition: opacity .235s ease-in-out;
    
    &:hover {
      opacity: .5;
    }
  }
  
  .fa {
    vertical-align: middle;
    font-size: 21px;
  }
}
    </style>
  </header>
 <br>

  <main class="content">
  	<h1><img src="{!!asset('public/assets/new/img/logo.png')!!}" height="50px" width="50px" /></h1>
    <h1>MASS TV</h1>
    <h2>Thanks for dropping by.</h2>
    <h2>While we are setting up our showcase please feel free to go to the following links 
and have fun watching our streaming videos.</h2>
<!-- <h2><a href="https://play.google.com/store/apps/details?id=com.desi.original.masstv">Android link</a></h2> --> 
<!-- <h2><a href="https://apps.apple.com/us/app/masstv/id1547467246">iOS link</a></h2> -->
<h2><a href="https://apps.apple.com/us/app/masstv/id1547467246#?platform=iphone" target="_blank"><img src="https://masstv.app/public/assets/app-store-png-logo-33116.png" width="200" height="100"></a></h2>
<h2><a href="https://play.google.com/store/apps/details?id=com.desi.original.masstv&showAllReviews=true" target="_blank"><img src="https://masstv.app/public/assets/google-play-badge-128x128.png" width="100" height="100"></a></h2>


    <p>Our website is under construction. We`ll be here soon<br />with our new awesome site.</p>

    <!-- <form action="">
      <input id="form-email" name="form-email" type="email" placeholder="Your email address" />
      <input type="submit" value="Notify me" />
    </form> -->
  </main>

  <!-- <footer>
    <ul class="footer__links">
      <li><a href="#"><span class="fa fa-twitter"></span></a></li>
      <li><a href="#"><span class="fa fa-facebook"></span></a></li>
      <li><a href="#"><span class="fa fa-google-plus"></span></a></li>
      <li><a href="#"><span class="fa fa-github"></span></a></li>
      <li><a href="#"><span class="fa fa-dribbble"></span></a></li>
    </ul>
  </footer> -->
  <script type="text/javascript">
    (() => {
  // Specify the deadline date
  const deadlineDate = new Date('December 31, 2099 23:59:59').getTime();
  
  // Cache all countdown boxes into consts
  const countdownDays = document.querySelector('.countdown__days .number');
  const countdownHours= document.querySelector('.countdown__hours .number');
  const countdownMinutes= document.querySelector('.countdown__minutes .number');
  const countdownSeconds= document.querySelector('.countdown__seconds .number');

  // Update the count down every 1 second (1000 milliseconds)
  setInterval(() => {    
    // Get current date and time
    const currentDate = new Date().getTime();

    // Calculate the distance between current date and time and the deadline date and time
    const distance = deadlineDate - currentDate;

    // Calculations the data for remaining days, hours, minutes and seconds
    const days = Math.floor(distance / (1000 * 60 * 60 * 2200));
    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    // Insert the result data into individual countdown boxes
    countdownDays.innerHTML = days;
    countdownHours.innerHTML = hours;
    countdownMinutes.innerHTML = minutes;
    countdownSeconds.innerHTML = seconds;
  }, 1000);
})();
  </script>
</div>
