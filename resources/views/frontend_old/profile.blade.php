@extends('layouts.masterweb')

@section('title', 'MassTV')

@section('content')
<style>
body {font-family: Arial;}

/* Style the tab */
.tab {
  overflow: hidden;
  border: 1px solid #000;
  background-color: #transparent;
}

/* Style the buttons inside the tab */
.tab button {
  background-color: inherit;
  float: left;
  border: none;
  color:#fff;
  outline: none;
  cursor: pointer;
  padding: 14px 16px;
  transition: 0.3s;
  font-size: 17px;
}

/* Change background color of buttons on hover */
.tab button:hover {
  background-color: #000;
}

/* Create an active/current tablink class */
.tab button.active {
  background-color: #000;
}

/* Style the tab content */
.tabcontent {
  display: none;
  padding: 6px 12px;
  border: 1px solid #000;
  border-top: none;
  background-color: #000;
}
.profile {
            background:#000
        }
        .profile h1{
            font-size: 30px;
            color: #fff;
            font-weight: bold;
        }
        .profile h3{
            font-size: 20px;
            color: #fff;
            font-weight: bold;
        }
        .profile .box-card{
            background:#000;
            padding: 20px;
            /*box-shadow: 0px 0 10px #efefef;*/
        }
        .profile .detail h4{
            text-align:center;
            color:black;
        }
        .profile.profile ul{margin:0;padding: 0;}
        .profile.profile ul li{
            list-style: none;
            font-size: 18px;
            font-weight:bold;
        }
        .profile.profile ul li span{
            padding:0px;
            font-size: 16px;
            font-weight:400;
        }
        .profile-detail p{
            color:grey;
        }
        .active{
            display: block;
        }
        .box-card ul ,img{
            padding-bottom:10px!important;
        }
</style>
<body>
<div class="container" style="padding:30px ;">
    <div class="row" style="padding-top:80px;">
        <div class="col-sm-12">
      
<div class="tab">
  <button class="tablinks active" onclick="openCity(event, 'profile')">Profile</button>
  <button class="tablinks" onclick="openCity(event, 'Earning')">Earning</button>
</div>

<div id="profile" class="tabcontent active">
  <h3>Profile</h3>
  <div class="profile pd50">
    <div class="container">
        <div class="row">
            <div class="col-sm-4">
                <div class="box-card">
                    <img src="{{$user_details->profile_picture}}" width="100%";>
                    <hr>
                    <div class="detail">
                        <h4>User Name</h4>
                        <ul>
                            <li> User Name:<span>{{$user_details->name}}</span></li>
                            <li> IP:<span>{{$user_details->ip_address}}</span></li>
                        </ul>
                        <!-- <a href="#">Edit Profile</a> -->
                    </div>
                </div>
                
            </div>
            <div class="col-sm-8">
                <div class="box-card">
                    <h1>About</h1>
                    <div class="profile-detail">
                        <h3>Phone Number:</h3>
                        <p>{{$user_details->phone_number}}</p>
                    </div>
                    <div class="profile-detail">
                        <h3>Email:</h3>
                        <p>{{$user_details->email}}</p>
                    </div>
                    <div class="profile-detail">
                        <h3>Location:</h3>
                        <p>{{$user_details->city}}, {{$user_details->state}}, {{$user_details->country}}</p>
                    </div>                        
                    <hr>
                   <!--  <h1>Billing Details</h1> -->
                    <!-- <div class="profile-detail">
                        <h3>Services:</h3>
                        <p> None</p>
                    </div> -->
                   <!--  <div class="profile-detail">
                        <h3>Bill Payable: </h3>
                        <p>$40</p>
                    </div> -->
                   <!--  <div class="profile-detail">
                        <h3>Total Amount Paid: </h3>
                        <p>$560</p>
                    </div> -->
                   <!--  <hr> -->
                    <!-- <a href="#">Reset Password </a> -->
                </div>                        
            </div>
        </div>
    </div>
</div>
</div>


<div id="Earning" class="tabcontent">
  <h3>Earning</h3>
  <div class=" profile row">
      <div class="col-sm-12">
        <div class="box-card" style="overflow-y:scroll;height:600px">
            <div class="row">
                <?php if(!empty($usersvideos)){ ?>  
        <?php foreach($usersvideos as $val){ ?>
            <div class="row">
                <div class="col-sm-4">
                    <img src="{{$val['thumb']}}" width="100%";>
            
                </div>
                <div class="col-sm-8">
                    <ul>
                        <li> {{$val['title']}}</li>
                        <li><span>{{$val['category']}}</span></li>
                        <li> Video Earning : <span>{{$val['earning']}}</span></li>
                    </ul>
                </div>
            </div>
            <?php } }else{  ?>
                <div class="row">
                <div class="col-sm-4">
                    <img src="https://www.oasisalignment.com/wp-content/uploads/2018/07/video-icon.png" width="100%";>
            
                </div>
                <div class="col-sm-8">
                    <ul>
                        <li> No videos.</li>
                        <li><span>Please upload your content.</span></li>
                        <li> Video Earning : <span>$0</span></li>
                    </ul>
                </div>
            </div>
            <?php } ?>
              
              
              
            </div>
        </div>
        
      </div>
  </div>
</div>
      
</div>
</div>
</div>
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
   
 @endsection

