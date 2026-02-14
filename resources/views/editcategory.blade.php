@extends('layouts.master')

@section('title', 'Category ')

@section('content')


 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Edit Category</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
              <li class="breadcrumb-item"><a href="{{ url('category') }}">Category</a></li>
              <li class="breadcrumb-item active">Edit Category</li>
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
                <h3 class="card-title">Edit Master Category Data</h3>
                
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

              <form action="{{ url('updatecategory') }}" method="post" enctype="multipart/form-data">
                  @csrf
                <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">Banner Name</label>
                    <input type="text" name="name" class="form-control" value="{{$category->name}}" readonly>
                    <input type="hidden" name="id" class="form-control" value="{{$category->id}}">
                  </div>
                  <?php if(!empty($category->banner_image)){
                     $image = url('images').'/'.$category->banner_image;
                     }else{
                     $image = "";
                     }  
                     ?>
                  <div class="form-group">
                    <label for="exampleInputFile">Banner Image</label>
                    <img src="{{$image}}" id="img1" class="img1" height="100px" width="100px">
                    <input type="file" name="banner_image" class="form-control" id="banner_image" value="{{$category->banner_image}}" onchange="validateImage()">
                        
                    </div>
                  </div>
                 
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Submit</button>
                   <a class="btn btn-danger" href="{{url('category')}}">Back</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div><!-- /.container-fluid -->
       <script>
          function validateImage(){
               var input = document.getElementById("banner_image");
               var file = input.value.split("\\");
               var fileName = file[file.length-1];
               var res = fileName.split(".");
               var fileType = res[1];
              // alert(fileType);
               const validImageTypes = ['gif', 'jpeg', 'png', 'jpg', 'svg'];
                if (!validImageTypes.includes(fileType)) {
                  // alert("Invalid Format");
                   document.getElementById('banner_image').value= null;
                    swal({
                    title: "OOPS!",
                    text: "Please use 'jpeg,png,jpg,gif,svg' these image formats!!",
                    type: "warning",
                    confirmButtonText: "Ok"
                }, function() {
                   // window.location = "";
                }, 1000);
                    }
            
          }
      </script>
    </section>
    @endsection