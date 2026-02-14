@extends('layouts.master')

@section('title', 'Edit Admin Upload Video')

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

div.gallery img,div.gallery video {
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
            <h1 class="m-0">Edit Web Series Season</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
              <li class="breadcrumb-item"><a href="{{ url('category') }}">Category</a></li>
              <li class="breadcrumb-item "><a href="{{ url('webserieslist') }}">Web Series List</a></li>
              <li class="breadcrumb-item "><a href="{{ url('webseriesseason',$season->id) }}">{{ $season->title }} </a></li>
              <li class="breadcrumb-item active">Edit season {{ $season->season }}</li>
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
                <h3 class="card-title">Edit ({{ $season->title.' - '.$season->season }}) Info</h3>
                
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

              <form action="{{ url('update-webseries-season') }}" method="post" enctype="multipart/form-data">
                  @csrf
                <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">Web SeriesTitle</label>
                    <input type="text" name="title" value="{{$season->title}}" class="form-control" readonly="readonly">
                    <input type="hidden" name="id" value="{{$season->id}}" class="form-control">
                  </div>

                  <div class="form-group">
                    <label for="exampleInputEmail1">Season</label>
                    <input type="text" name="season" value="{{$season->season}}" class="form-control" readonly="readonly">
                  </div>
                 
                  <div class="form-group">
                    <label for="exampleInputFile">Season Description</label>
                    <input type="text" name="subtitle" value="{{$season->subtitle}}" class="form-control">
                  </div>

                    <div class="gallery">
                      <?php if($season->thumb){ ?>
                        <a target="_blank" href="{{ $season->thumb }}">
                          <img src="{{ $season->thumb }}" alt="Cinque Terre" width="600" height="400">
                        </a>
                        <div class="desc">Uploaded Image</div>
                      <?php }else{ ?>
                        <div class="desc">No Image Uploaded</div>
                      <?php } ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="banner_image">Banner Image</label>
                        <input type="file" name="thumb" class="form-control" accept="image/*">
                    </div>
                  
                  </div>
                 
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Submit</button>
                  <a class="btn btn-danger" href="{{url($season->redirect_url)}}">Back</a>
                </div>
              </form>
              <audio id="audio"></audio>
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

