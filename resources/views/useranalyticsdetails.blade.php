@extends('layouts.master')

@section('title', 'User Analytics')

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
            <h1 class="m-0">User Analytics Details</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
             <li class="breadcrumb-item"><a href="{{url('/dashboard')}}">Home</a></li>
              <li class="breadcrumb-item active"><a href="{{url('/useranalytics')}}">User Analytics</a></li>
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
                <h3 class="card-title">User Analytics Details</h3>
                <!--<a href="#" style="float:right">Add Admin User</a>-->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table class="table table-bordered" id="videotable">
                  <thead>
                    <tr>
                      <th style="width: 10px">#</th>
                      <th>Country</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $x = 1; ?> 
                     @foreach($result as $val) 
                    
                    <tr>
                      <td>{{$x++}}</td>
                      <td>{{$val['from_country']}}</td>
                    </tr>
                     @endforeach
                  </tbody>
                  
                </table>
               
              </div>
          </div>
        </div>
      </div>
      <!-- /.container-fluid -->
       <script>
      $(document).ready(function() {

       $('#videotable').DataTable();
      });
    </script>
    </section>
    @endsection