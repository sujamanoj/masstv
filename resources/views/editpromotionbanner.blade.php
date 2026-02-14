<?php 
  // pp($promotion_banner);
?>

@extends('layouts.master')

@section('title', 'Website Banner ')

@section('content')

<style>
div.gallery {
  margin: 10px;
  border: 1px solid #ccc;
  /*float: left;*/
  width: 180px;
}

div.gallery:hover {
  border: 1px solid #777;
}

div.gallery img {
  width: 100%;
  height: auto;
}

div.desc {
  padding: 15px;
  text-align: center;
}
</style>

 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Add Promotion Banner</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
              <li class="breadcrumb-item active">Add Promotion Banner</li>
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
                <h3 class="card-title">Add Promotion Banner</h3>
                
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
              <form action="{{ url('updatepromotionbanner') }}" method="post" enctype="multipart/form-data">
                  @csrf
                <div class="card-body">
                  <div class="form-group">
                    <label for="banner_name">Banner Name</label>
                    <input type="text" name="name" class="form-control" id="banner_name" value="{{ @$promotion_banner['name'] }}" >
                        
                    </div>

                    <div class="gallery">
                      <?php if($promotion_banner['banner_image']){ ?>
                        <a target="_blank" href="{{ $promotion_banner['banner_image'] }}">
                          <img src="{{ $promotion_banner['banner_image'] }}" alt="Cinque Terre" width="600" height="400">
                        </a>
                        <div class="desc">Uploaded Image</div>
                      <?php }else{ ?>
                        <div class="desc">No Image Uploaded</div>
                      <?php } ?>
                    </div>
                    
                    <div class="form-group">
                    <label for="banner_image">Banner Image</label>
                    <input type="file" name="banner_image" class="form-control" id="banner_image">
                    <input type="hidden" name="id" class="form-control" value="{{ ___encrypt($promotion_banner['id']) }}">
                        
                    </div>

                    <div class="form-group">
                    <label for="banner_website_url">Banner Website Url</label>
                    <input type="text" name="website_url" class="form-control" id="banner_website_url" value="{{ @$promotion_banner['website_url'] }}" >
                        
                    </div>
                  </div>
                 
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Submit</button>
                 <a class="btn btn-danger" href="{{url('promotionbanner')}}">Back</a>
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