@extends('layouts.master')

@section('title', 'Send Notification')

@section('content')


 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Send Notification</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
              <li class="breadcrumb-item active"><a href="javascript:void(0)">Send Notification</a></li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>

  <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <!-- <h3 class="card-title">Add Admin User</h3> -->
                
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
              <form action="{{ url('sendnotification') }}" method="post" enctype="multipart/form-data">
                  @csrf
                <div class="card-body">
                    
                 <div class="form-group">
                    <label for="exampleInputFile">User</label>
                    <select class="form-control" id="user" name="user">
                        <option selected disabled>Please select user</option>
                        <?php foreach($userdetails as $val){ ?>
                        <option value="{{$val->id}}">{{$val->name}}</option>
                        <?php } ?>
                      </select>
                    </div>    
                    
                  <div class="form-group">
                    <label for="exampleInputEmail1">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter Title" required>
                  </div>
                  
                  <div class="form-group">
                    <label for="exampleInputEmail1">Message</label>
                    <input type="text" name="message" class="form-control" placeholder="Enter Message" required>
                  </div>
                  
                  </div>
                 
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Submit</button>
                   <!--<a class="btn btn-danger" href="{{url('admins')}}">Back</a>-->
                </div>
              </form>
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
      </div><!-- /.container-fluid -->
    </section>
    @endsection