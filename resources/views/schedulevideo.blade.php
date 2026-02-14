@extends('layouts.master')

@section('title', 'Schedule Uploaded Video')

@section('content')

<style>
    table {
    display: block;
    overflow-x: auto;
    white-space: nowrap;
}
</style>
 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Schedule Uploaded Video</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{url('/dashboard')}}">Home</a></li>
              <!-- <li class="breadcrumb-item"><a href="#">Videos</a></li> -->
              <li class="breadcrumb-item active">Schedule Uploaded Video</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
                  	@if ($message = Session::get('success'))

                <div class="alert alert-success alert-block">
                
                    <button type="button" class="close" data-dismiss="alert">×</button>    
                
                    <strong>{{ $message }}</strong>
                
                </div>
                
                @endif
                
                  
                
                @if ($message = Session::get('error'))
                
                <div class="alert alert-danger alert-block">
                
                    <button type="button" class="close" data-dismiss="alert">×</button>    
                
                    <strong>{{ $message }}</strong>
                
                </div>
                
                @endif

  <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Schedule Uploaded Video</h3>
                <!--<a href="#" style="float:right">Upload Video</a>-->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table class="table table-bordered" id="videotable">
                  <thead>
                    <tr>
                      <th style="width: 10px">#</th>
                      <!--<th>User Name</th>-->
                      <th>Title</th>
                      <th>Category</th>
                      <th>Thumbnail</th>
                      <th>Source</th>
                      <th>From</th>
                      <th>Duration</th>
                      <th style="width: 40px">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                     <?php $x = 1; ?> 
                     @foreach($videos as $val) 
                     
                     <?php  
                     if(!empty($val->thumb)){
                     $thumb = url('images').'/'.$val->thumb;
                     }else{
                     $thumb = "";
                     }  
                     ?>

                     <?php  
                     if($val->uploaded_by == 1){
                      $uploaded_by = "App";
                     }elseif($val->uploaded_by == 2){
                      $uploaded_by = "Admin";
                     }else{
                      $uploaded_by = "Website";
                     }  
                     ?>
                    <tr>
                      <td>{{$x++}}</td>
                      <!--<td>{{$val->user_id}}</td>-->
                      <td>{{$val->title}}</td>
                      <td>{{$val->category}}</td>
                      <?php if(!empty($thumb)){ ?>
                      <td><img src="{{$thumb}}" height="100" width="100"></td>
                      <?php }else{ ?>
                      <td>No Thumbnail Found</td>
                      <?php } ?>
                      <td><a href="{{'https://d3ogz6xbro5l3w.cloudfront.net/'.$val->source}}" target="_blank">{{$val->source}}</a></td>
                      <td>{{$uploaded_by}}</td>
                      <td>{{$val->duration}}</td>
                      <td><form action="#" method="POST">
                       <a class="btn btn-info btn-sm" href="{{ url('schedulevideoform',$val->id)}}">Schedule</a>
                       <a class="btn btn-primary btn-sm" href="{{ url('userdetailsbyid',$val->user_id)}}">User Details</a>
                        <a class="btn btn-danger btn-sm" href="{{ url('makevideoadsfromschedule',$val->id)}}">Auto Fill</a>
                       @csrf
                      <!--<button type="submit" class="btn btn-danger btn-sm">Deactivate</button>-->
                      </form></td>
                    </tr>
                     @endforeach
                  </tbody>
                  
                </table>
               
              </div>
              <!-- /.card-body -->

            
            <!-- /.card -->
          </div>
           
          <!-- /.col -->
         
          <!-- /.col -->
        </div>
      
        <!-- /.row -->
        
        <!-- /.row -->
      
        <!-- /.row -->
        
        <!-- /.row -->
        
        <!-- /.row -->
      </div><!-- /.container-fluid -->
      <script>
      $(document).ready(function() {

       $('#videotable').DataTable();
      });
    </script>
    </section>
    @endsection