<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Mass TV | Dashboard</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{!!asset('public/assets/plugins/fontawesome-free/css/all.min.css')!!}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="{!!asset('public/assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css')!!}">
  <!-- iCheck -->
  <link rel="stylesheet" href="{!!asset('public/assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css')!!}">
  <!-- JQVMap -->
  <link rel="stylesheet" href="{!!asset('public/assets/plugins/jqvmap/jqvmap.min.css')!!}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{!!asset('public/assets/dist/css/adminlte.min.css')!!}">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="{!!asset('public/assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css')!!}">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="{!!asset('public/assets/plugins/daterangepicker/daterangepicker.css')!!}">
  <!-- summernote -->
  <link rel="stylesheet" href="{!!asset('public/assets/plugins/summernote/summernote-bs4.min.css')!!}">
  <!-- bootstrap datepicker -->
  <script src="https://cdn.jsdelivr.net/timepicker.js/latest/timepicker.min.js"></script>
<link href="https://cdn.jsdelivr.net/timepicker.js/latest/timepicker.min.css" rel="stylesheet"/>
  
<!-- jquery datatable -->
<script src="https://code.jquery.com/jquery-1.12.3.js"></script>
<script src="https://cdn.datatables.net/1.10.12/js/jquery.dataTables.min.js" defer></script>
<script src="https://cdn.datatables.net/1.10.12/js/dataTables.bootstrap.min.js"></script>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.12/css/dataTables.bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>

<!-- Sweet Alert -->
 <script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">



 
</head>
<body class="hold-transition sidebar-mini layout-fixed" oncontextmenu="return false;">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    <!--  <li class="nav-item d-none d-sm-inline-block">-->
    <!--    <a href="index3.html" class="nav-link">Home</a>-->
    <!--  </li>-->
    <!--  <li class="nav-item d-none d-sm-inline-block">-->
    <!--    <a href="#" class="nav-link">Contact</a>-->
    <!--  </li>-->
    </ul>

    <!-- SEARCH FORM -->
    <!--<form class="form-inline ml-3">-->
    <!--  <div class="input-group input-group-sm">-->
    <!--    <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">-->
    <!--    <div class="input-group-append">-->
    <!--      <button class="btn btn-navbar" type="submit">-->
    <!--        <i class="fas fa-search"></i>-->
    <!--      </button>-->
    <!--    </div>-->
    <!--  </div>-->
    <!--</form>-->

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Messages Dropdown Menu -->
      <!--<li class="nav-item dropdown">-->
      <!--  <a class="nav-link" data-toggle="dropdown" href="#">-->
      <!--    <i class="far fa-comments"></i>-->
      <!--    <span class="badge badge-danger navbar-badge">3</span>-->
      <!--  </a>-->
      <!--  <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">-->
      <!--    <a href="#" class="dropdown-item">-->
            <!-- Message Start -->
      <!--      <div class="media">-->
      <!--        <img src="{!!asset('public/assets/dist/img/user1-128x128.jpg')!!}" alt="User Avatar" class="img-size-50 mr-3 img-circle">-->
      <!--        <div class="media-body">-->
      <!--          <h3 class="dropdown-item-title">-->
      <!--            Brad Diesel-->
      <!--            <span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span>-->
      <!--          </h3>-->
      <!--          <p class="text-sm">Call me whenever you can...</p>-->
      <!--          <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>-->
      <!--        </div>-->
      <!--      </div>-->
            <!-- Message End -->
      <!--    </a>-->
      <!--    <div class="dropdown-divider"></div>-->
      <!--    <a href="#" class="dropdown-item">-->
            <!-- Message Start -->
      <!--      <div class="media">-->
      <!--        <img src="{!!asset('public/assets/dist/img/user8-128x128.jpg')!!}" alt="User Avatar" class="img-size-50 img-circle mr-3">-->
      <!--        <div class="media-body">-->
      <!--          <h3 class="dropdown-item-title">-->
      <!--            John Pierce-->
      <!--            <span class="float-right text-sm text-muted"><i class="fas fa-star"></i></span>-->
      <!--          </h3>-->
      <!--          <p class="text-sm">I got your message bro</p>-->
      <!--          <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>-->
      <!--        </div>-->
      <!--      </div>-->
            <!-- Message End -->
      <!--    </a>-->
      <!--    <div class="dropdown-divider"></div>-->
      <!--    <a href="#" class="dropdown-item">-->
            <!-- Message Start -->
      <!--      <div class="media">-->
      <!--        <img src="{!!asset('public/assets/dist/img/user3-128x128.jpg')!!}" alt="User Avatar" class="img-size-50 img-circle mr-3">-->
      <!--        <div class="media-body">-->
      <!--          <h3 class="dropdown-item-title">-->
      <!--            Nora Silvester-->
      <!--            <span class="float-right text-sm text-warning"><i class="fas fa-star"></i></span>-->
      <!--          </h3>-->
      <!--          <p class="text-sm">The subject goes here</p>-->
      <!--          <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>-->
      <!--        </div>-->
      <!--      </div>-->
            <!-- Message End -->
      <!--    </a>-->
      <!--    <div class="dropdown-divider"></div>-->
      <!--    <a href="#" class="dropdown-item dropdown-footer">See All Messages</a>-->
      <!--  </div>-->
      <!--</li>-->
      <!-- Notifications Dropdown Menu -->
      <!--<li class="nav-item dropdown">-->
      <!--  <a class="nav-link" data-toggle="dropdown" href="#">-->
      <!--    <i class="far fa-bell"></i>-->
      <!--    <span class="badge badge-warning navbar-badge">15</span>-->
      <!--  </a>-->
      <!--  <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">-->
      <!--    <span class="dropdown-item dropdown-header">15 Notifications</span>-->
      <!--    <div class="dropdown-divider"></div>-->
      <!--    <a href="#" class="dropdown-item">-->
      <!--      <i class="fas fa-envelope mr-2"></i> 4 new messages-->
      <!--      <span class="float-right text-muted text-sm">3 mins</span>-->
      <!--    </a>-->
      <!--    <div class="dropdown-divider"></div>-->
      <!--    <a href="#" class="dropdown-item">-->
      <!--      <i class="fas fa-users mr-2"></i> 8 friend requests-->
      <!--      <span class="float-right text-muted text-sm">12 hours</span>-->
      <!--    </a>-->
      <!--    <div class="dropdown-divider"></div>-->
      <!--    <a href="#" class="dropdown-item">-->
      <!--      <i class="fas fa-file mr-2"></i> 3 new reports-->
      <!--      <span class="float-right text-muted text-sm">2 days</span>-->
      <!--    </a>-->
      <!--    <div class="dropdown-divider"></div>-->
      <!--    <a href="#" class="dropdown-item dropdown-footer">See All Notifications</a>-->
      <!--  </div>-->
      <!--</li>-->
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
      <!-- <li class="nav-item">
        <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
          <i class="fas fa-th-large"></i>
        </a>
      </li> -->
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ url('dashboard') }}" class="brand-link">
      <img src="{!!asset('public/assets/image/logo111.jpeg')!!}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Mass TV</span><br><br>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <!-- <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{!!asset('public/assets/dist/img/user2-160x160.jpg')!!}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">Admin</a>
        </div>
      </div> -->
     
      <!-- SidebarSearch Form -->
      <!-- <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div> -->

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
           <li class="nav-item">
            <a href="{{ url('category') }}" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Categories
               <!--  <i class="right fas fa-angle-left"></i> -->
              </p>
            </a>
           
          </li>  
          
          <li class="nav-item">
            <a href="{{url('livestreamingadmin')}}" class="nav-link">
              <i class="nav-icon far fa fa-circle"></i>
              <p>
                Live Streaming
              </p>
            </a>
        </li>
           <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-chart-pie"></i>
              <p>
                Videos
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ url('allvideo') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>All Videos</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('usersvideo') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>App Videos</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('adminvideo') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Admin's Video</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('originals') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Originals</p>
                </a>
              </li>
               <li class="nav-item">
                <a href="{{ url('webvideo') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Website Video</p>
                </a>
              </li>
                <li class="nav-item">
                <a href="{{ url('webserieslist')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Web Series</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('livevideo')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Live Videos</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('ondemandvideos')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>On Demand Videos</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{('schedulevideo')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Schedule Live Videos</p>
                </a>
              </li>
            </ul>
          </li> 
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-tree"></i>
              <p>
                Creator Section
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ url('userquery')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>User's Query</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('userdetails')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>User's Details</p>
                </a>
              </li>
            <li class="nav-item">
            <a href="{{url('userslocation')}}" class="nav-link">
              <i class="far fa-circle nav-icon"></i>
              <p>
                User's Location
              </p>
            </a>
        </li>
         
            </ul>
          </li> 
          <?php $user_type = Session::get('user_type'); ?>
           <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-edit"></i>
              <p>
                Purchased Videos
                 <i class="fas fa-angle-left right"></i> 
              </p>
            </a>
           <ul class="nav nav-treeview">
                <li class="nav-item">
                <?php if($user_type == "1"){ ?>
                <a href="{{ url('approvedvideoslist')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Approved Videos</p>
                </a>
                <?php }else{  ?>
                 <a href="#" class="nav-link">
                  <i class="far fa-circle nav-icon text-danger"></i>
                  <p>Approved Videos</p>
                </a>
                <?php } ?>
              </li>
            
             <!-- <li class="nav-item">
                <a href="{{ url('subscriptiondetails')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Subscription Plans</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('usersubscriptiondetails')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>User's Subscription Details</p>
                </a>
              </li>
               <li class="nav-item">
                <a href="{{ url('promocode')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Promo Codes</p>
                </a>
              </li>-->
            <!--  <li class="nav-item">
                <a href="pages/forms/validation.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Validation</p>
                </a>
              </li>
            </ul> -->
          </li> 
          
        
          
        </ul>
         <li class="nav-item">
             <?php if($user_type == "1"){ ?>
            <a href="{{url('useranalytics')}}" class="nav-link">
              <i class="nav-icon far fa fa-circle"></i>
              <p>
                User Analytics
              </p>
            </a>
            <?php }else{ ?>
              <a href="#" class="nav-link">
              <i class="nav-icon far fa fa-circle text-danger"></i>
              <p>
                User Analytics
              </p>
            </a>
            <?php } ?>
        </li>

         <li class="nav-item">
             <?php if($user_type == "1"){ ?>
            <a href="{{url('useractivity')}}" class="nav-link">
              <i class="nav-icon far fa fa-circle"></i>
              <p>
                User Activity
              </p>
            </a>
            <?php }else{ ?>
              <a href="#" class="nav-link">
              <i class="nav-icon far fa fa-circle text-danger"></i>
              <p>
                User Activity
              </p>
            </a>
            <?php } ?>
        </li>

        <!-- <li class="nav-item">-->
        <!--    <a href="{{url('awsupload')}}" class="nav-link">-->
        <!--      <i class="nav-icon far fa fa-circle"></i>-->
        <!--      <p>-->
        <!--        AWS S3 Upload-->
        <!--      </p>-->
        <!--    </a>-->
        <!--</li>-->
        <li class="nav-item">
            <a href="{{url('notification')}}" class="nav-link">
              <i class="nav-icon far fa fa-circle"></i>
              <p>
                Send Notification
              </p>
            </a>
        </li>
          <li class="nav-item">
            <a href="{{url('blockedvideos')}}" class="nav-link">
              <i class="nav-icon far fa fa-trash"></i>
              <p>
                Blocked Videos
              </p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{url('todayscheduledvideos')}}" class="nav-link">
              <i class="nav-icon far fa-circle"></i>
              <p>
                Today's Scheduled Videos
              </p>
            </a>
        </li>
        
         <li class="nav-item">
            <a href="{{url('deletedvideos')}}" class="nav-link">
              <i class="nav-icon far fa fa-trash"></i>
              <p>
                Deleted Videos
              </p>
            </a>
        </li> 
        <li class="nav-item">
            <a href="{{url('autofillvideos')}}" class="nav-link">
              <i class="nav-icon far fa-circle"></i>
              <p>
                Auto Fill Videos
              </p>
            </a>
        </li>
         <li class="nav-item">
            <a href="{{url('partner')}}" class="nav-link">
              <i class="nav-icon far fa fa-circle"></i>
              <p>
                Partners
              </p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{url('jobportal')}}" class="nav-link">
              <i class="nav-icon far fa fa-circle"></i>
              <p>
                Job Portal
              </p>
            </a>
        </li>
         <li class="nav-item">
             <?php if($user_type == "1"){ ?>
            <a href="{{url('admins')}}" class="nav-link">
              <i class="nav-icon far fa-circle"></i>
              <p>
                Admin Users
              </p>
            </a>
            <?php }else{ ?>
             <a href="#" class="nav-link">
              <i class="nav-icon far fa-circle text-danger"></i>
              <p>
                Admin Users
              </p>
            </a>
            <?php } ?>
        </li>
         
         <li class="nav-item">
            <a href="{{url('banner')}}" class="nav-link">
              <i class="nav-icon far fa-circle text-warning"></i>
              <p>
                Website banners
              </p>
            </a>
             </li> 
                 <li class="nav-item">
            <a href="{{url('promotionbanner')}}" class="nav-link">
              <i class="nav-icon far fa-circle text-warning"></i>
              <p>
                Promotion Banners
              </p>
            </a>
          </li>
        <li class="nav-item">
            <a href="{{url('logout')}}" class="nav-link">
              <i class="nav-icon far fa-circle text-warning"></i>
              <p>
                Logout
              </p>
            </a>
             </li> 
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

    <div class="container-fluid">

    @yield('content')

    </div>

  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <strong>Copyright &copy; 2020-2024 <a href="#">TechnoDroidz</a>.</strong>
    All rights reserved.
    <!-- <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 2.0
    </div>
 -->  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->


  <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
<!-- jQuery -->
<script src="{!!asset('public/assets/plugins/jquery/jquery.min.js')!!}"></script>
<!-- jQuery UI 1.11.4 -->
<script src="{!!asset('public/assets/plugins/jquery-ui/jquery-ui.min.js')!!}"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="{!!asset('public/assets/plugins/bootstrap/js/bootstrap.bundle.min.js')!!}"></script>
<!-- ChartJS -->
<script src="{!!asset('public/assets/plugins/chart.js/Chart.min.js')!!}"></script>
<!-- Sparkline -->
<script src="{!!asset('public/assets/plugins/sparklines/sparkline.js')!!}"></script>
<!-- JQVMap -->
<script src="{!!asset('public/assets/plugins/jqvmap/jquery.vmap.min.js')!!}"></script>
<script src="{!!asset('public/assets/plugins/jqvmap/maps/jquery.vmap.usa.js')!!}"></script>
<!-- jQuery Knob Chart -->
<script src="{!!asset('public/assets/plugins/jquery-knob/jquery.knob.min.js')!!}"></script>
<!-- daterangepicker -->
<script src="{!!asset('public/assets/plugins/moment/moment.min.js')!!}"></script>
<script src="{!!asset('public/assets/plugins/daterangepicker/daterangepicker.js')!!}"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="{!!asset('public/assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js')!!}"></script>
<!-- bs-custom-file-input -->
<script src="{!!asset('public/assets/plugins/bs-custom-file-input/bs-custom-file-input.min.js')!!}"></script>
<!-- Summernote -->
<script src="{!!asset('public/assets/plugins/summernote/summernote-bs4.min.js')!!}"></script>
<!-- overlayScrollbars -->
<script src="{!!asset('public/assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')!!}"></script>
<!-- AdminLTE App -->
<script src="{!!asset('public/assets/dist/js/adminlte.js')!!}"></script>
<!-- AdminLTE for demo purposes -->
<script src="{!!asset('public/assets/dist/js/demo.js')!!}"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="{!!asset('public/assets/dist/js/pages/dashboard.js')!!}"></script>

</body>
</html>
