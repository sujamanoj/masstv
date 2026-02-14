@extends('layouts.master')

@section('title', 'Website Banner')

@section('content')
<style>
    table {
   /* display: block;*/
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
            <h1 class="m-0">Promotion Banner</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
              <li class="breadcrumb-item active">Promotion Banner</li>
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
                <h3 class="card-title">Website Banner</h3>
                <a href="{{ url('addpromotionbanner')}}" style="float:right">Add Promotion Banner</a>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table class="table table-bordered" id="bannertable">
                  <thead>
                    <tr>
                      <th style="width: 10px">#</th>
                      <th>Title</th>
                      <th>Banner Image</th>
                      <th>Website URL</th>
                      <th>Action</th>
                      
                    </tr>
                  </thead>
                  <tbody>
                     <?php $x = 1; ?> 
                     @foreach($promotion_banner as $val) 
                    
                    <tr>
                      <td>{{$x++}}</td>
                      <td>{{$val['name']}}</td>

                      <?php if(!empty($val['banner_image'])){ ?>
                        <td><img src="{{$val['banner_image']}}" height="100" width="100"></td>
                      <?php }else{ ?>
                        <td>No Banner Found</td>
                      <?php } ?>

                      <td>{{$val['website_url']}}</td>
                      <td><form action="#" method="POST">
                       <a class="btn btn-info btn-sm" href="{{ url('editpromotionbanner',___encrypt($val['id']))}}">Edit</a>
                       <a class="btn btn-danger btn-sm" href="{{ url('deletepromotionbanner',___encrypt($val['id']))}}">Delete</a>
                       @csrf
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
      </div>
      <!-- /.container-fluid -->
       <script>
      $(document).ready(function() {

       $('#bannertable').DataTable();
      });
    </script>
    </section>
    @endsection