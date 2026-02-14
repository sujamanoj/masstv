@extends('layouts.master')

@section('title', 'Category ')

@section('content')
<style>
    table {
    /*display: block;*/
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
            <h1 class="m-0">Category</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{url('/dashboard')}}">Home</a></li>
              <li class="breadcrumb-item active">Category</li>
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
                <h3 class="card-title">Master Category Data</h3>
                <a href="{{ url('addcategory') }}" style="float:right">Add Category</a>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table class="table table-bordered" id="cat">
                  <thead>
                    <tr>
                      <th style="width: 10px">#</th>
                      <th>Name</th>
                      <th>Banner</th>
                      <th>Status</th>
                      <th style="width: 40px">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                     <?php $x = 1; ?> 
                     @foreach($category as $val) 
                   <?php  
                     if($val->status == "1"){
                     $status = "Active";
                     }else{
                     $status = "Inactive";
                     }  
                     ?>
                     
                     <?php  
                     if(!empty($val->banner_image)){
                     $image = url('images').'/'.$val->banner_image;
                     }else{
                     $image = "";
                     }  
                     ?>
                    <tr>
                      <td>{{$x++}}</td>
                      <td>{{$val->name}}</td>
                      <?php if(!empty($image)){ ?>
                      <td><img src="{{$image}}" height="100" width="100"></td>
                      <?php }else{ ?>
                      <td>No Banner Found</td>
                      <?php } ?>
                      <td>{{$status}}</td>
                      <td><form action="#" method="POST">
                       <a class="btn btn-info btn-sm" href="{{ url('editcat',$val->id)}}">Edit</a>
                       <?php if($val->status == "0"){ ?>
                       <a class="btn btn-primary btn-sm" href="{{ url('activecat',$val->id)}}">Activate</a>
                     <?php }else{ ?>
                       <a class="btn btn-danger btn-sm" href="{{ url('deactivecat',$val->id)}}">Deactivate</a>
                     <?php } ?>
                       <?php if($val->name == 'Web Series'){ ?>
                          <a class="btn btn-info btn-sm" href="{{ url('webserieslist')}}">Web Series</a>
                        <?php }else{ ?>
                          <a class="btn btn-info btn-sm" href="{{ url('videosbycat',$val->id)}}">Videos</a>
                        <?php } ?>
                       @csrf
                      <!--<button type="submit" class="btn btn-danger btn-sm">Deactivate</button>-->
                      </form></td>
                      
                    </tr>
                     @endforeach
                  </tbody>
                </table>
              </div>
             
            </div>
            <!-- /.card -->

            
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
      </div>
      <!-- /.container-fluid -->
    <script>
      $(document).ready(function() {

       $('#cat').DataTable();
      });
    </script>
    </section>
    @endsection