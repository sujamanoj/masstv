@extends('layouts.master')

@section('title', 'Partners')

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
            <h1 class="m-0">Partners</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
              <li class="breadcrumb-item active">Partners</li>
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
                <h3 class="card-title">Partners</h3>
                <a href="{{ url('addpartner')}}" style="float:right">Add Partners</a>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table class="table table-bordered" id="videotable">
                  <thead>
                    <tr>
                      <th style="width: 10px">#</th>
                      <th>Partner Name</th>
                      <th>Partner Image</th>
                      <th>Status</th>
                      <th>Action</th>
                      
                    </tr>
                  </thead>
                  <tbody>
                     <?php $x = 1; ?> 
                     @foreach($details as $val) 
                     <?php 
                     if($val->status == '1'){ 
                        $status = "Active";
                     }else{
                        $status = "Inactive"; 
                     }    
                     ?>
                    
                    <tr>
                      <td>{{$x++}}</td>
                      <td>{{$val->name}}</td>
                      <!--<td>{{url('images').'/'.$val->image}}</td>-->
                      <?php if(!empty($val->image)){ ?>
                      <td><img src="{{url('images').'/'.$val->image}}" height="100" width="100"></td>
                      <?php }else{ ?>
                      <td>No Image Found</td>
                      <?php } ?>
                      <td>{{$status}}</td>
                      <td><form action="#" method="POST">
                          <?php if($val->status == '0'){ ?>
                       <a class="btn btn-primary btn-sm" href="{{ url('activepartner',$val->id)}}">Activate</a>
                       <?php } ?>
                        <?php if($val->status == '1'){ ?>
                       <a class="btn btn-danger btn-sm" href="{{ url('deactivepartner',$val->id)}}">Deactivate</a>
                        <?php } ?>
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
      </div>
      <!-- /.container-fluid -->
       <script>
      $(document).ready(function() {

       $('#videotable').DataTable();
      });
    </script>
    </section>
    @endsection