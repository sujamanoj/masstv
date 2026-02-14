@extends('layouts.master')

@section('title', 'Edit Original Video')

@section('content')


 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Edit Original Video</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
              <li class="breadcrumb-item"><a href="{{ url('originals') }}">Originals</a></li>
              <li class="breadcrumb-item active">Edit Original Video</li>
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
                <h3 class="card-title">Edit Original Video Form</h3>
                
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

              <form action="{{ url('updateoriginalvideo') }}" method="post" enctype="multipart/form-data">
                  @csrf
                <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">Title</label>
                    <input type="text" name="title" value="{{$videos->title}}" class="form-control">
                    <input type="hidden" name="id" value="{{$videos->id}}" class="form-control">
                  </div>
                 
                  <div class="form-group">
                    <label for="exampleInputFile">Category</label>
                    <!--<input type="text" name="category" value="{{$videos->category}}" class="form-control">-->
                    <select class="form-control" id="sel1" name="category">
                        <option selected disabled>Please select category</option>
                        <?php foreach($cat as $val){ ?>
                        <option value="{{$val->name}}"<?php  if($val->name== $videos->category){echo "selected";}?>>{{$val->name}}</option>
                        <?php } ?>
                      </select>
                    </div>
                    
                    <?php if(!empty($videos->thumb)){
                     $image = url('images').'/'.$videos->thumb;
                     }else{
                     $image = "";
                     }  
                     ?>
                    <div class="form-group">
                    <label for="exampleInputFile">Thumbnail</label>
                    <img src="{{$image}}" id="img1" class="img1" height="100px" width="100px">
                    <input type="text" name="thumb" value="{{$videos->thumb}}" class="form-control">
                    <input type="file" name="thumb1" class="form-control" id="thumb1"  onchange="validateImage()">
                    </div>
                    
                    <?php if(!empty($videos->source)){
                     $source = 'https://d3ogz6xbro5l3w.cloudfront.net/'.$videos->source;
                     }else{
                     $source = "";
                     }  
                     ?>
                    <div class="form-group">
                    <label for="exampleInputFile">Source</label>
                    <input type="text" name="source" value="{{$videos->source}}" class="form-control">
                    <input type="file" name="source1" class="form-control">
                   </div>
                  
                   <div class="form-group">
                    <label for="exampleInputFile">Description</label>
                    <input type="text" name="subtitle" value="{{$videos->subtitle}}" class="form-control">
                  </div>
                  
                  <div class="form-group">
                    <label for="exampleInputFile">Tags</label>
                    <input type="text" name="tags" value="{{$videos->tags}}" class="form-control">
                  </div>
                  </div>
                 
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Submit</button>
                  <a class="btn btn-danger" href="{{url('originals')}}">Back</a>
                </div>
              </form>
            </div>
          </div>
        </div>
     
      </div><!-- /.container-fluid -->
      <script>
          function validateImage(){
               var input = document.getElementById("thumb1");
               var file = input.value.split("\\");
               var fileName = file[file.length-1];
               var res = fileName.split(".");
               var fileType = res[1];
              // alert(fileType);
               const validImageTypes = ['gif', 'jpeg', 'png', 'jpg', 'svg'];
                if (!validImageTypes.includes(fileType)) {
                  // alert("Invalid Format");
                   document.getElementById('thumb1').value= null;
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