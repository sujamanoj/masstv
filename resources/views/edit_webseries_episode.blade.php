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
            <h1 class="m-0">Edit Web Series Episode Video</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
              <li class="breadcrumb-item"><a href="{{ url('category') }}">Category</a></li>
              <li class="breadcrumb-item "><a href="{{ url('webserieslist') }}">Web Series List</a></li>
              <li class="breadcrumb-item "><a href="{{ url('webseriesseason',$episode->id) }}">{{ $episode->title }} </a></li>
              <li class="breadcrumb-item "><a href="{{ url('webseriesepisode',$episode->id) }}">{{ $episode->season }} </a></li>
              <li class="breadcrumb-item active">Edit Episode {{ $episode->episode }}</li>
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
                <h3 class="card-title">Edit {{ $episode->tiltle.' - '.$episode->season.' - '.$episode->episode }}</h3>
                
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

              <form action="{{ url('update-webseries-episode') }}" method="post" enctype="multipart/form-data">
                  @csrf
                <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">Web SeriesTitle</label>
                    <input type="text" name="title" value="{{$episode->title}}" class="form-control" readonly="readonly">
                    <input type="hidden" name="id" value="{{$episode->id}}" class="form-control">
                  </div>

                  <div class="form-group">
                    <label for="exampleInputEmail1">Season</label>
                    <input type="text" name="season" value="{{$episode->season}}" class="form-control" readonly="readonly">
                  </div>

                  <div class="form-group">
                    <label for="exampleInputEmail1">Episode</label>
                    <input type="text" name="episode" value="{{$episode->episode}}" class="form-control" readonly="readonly">
                  </div>

                  <div class="form-group">
                    <label for="exampleInputEmail1">Episode Name</label>
                    <input type="text" name="episode_name" value="{{$episode->episode_name}}" class="form-control">
                  </div>
                 
                  <div class="form-group">
                    <label for="exampleInputFile">Episode Description</label>
                    <input type="text" name="episode_description" value="{{$episode->episode_description}}" class="form-control">
                  </div>

                  <div class="form-group">
                    <label for="exampleInputEmail1">Episode Duration</label>
                    <input type="text" name="episode" value="{{$episode->duration}}" class="form-control" readonly="readonly">
                  </div>

                  <div class="gallery">
                    <?php if($episode->source){ ?>
                      <video width="320" height="240" controls>
                        <source src="{{ $episode->source }}" >
                      </video>
                      <div class="desc">Uploaded Video</div>
                    <?php }else{ ?>
                      <div class="desc">No Video Uploaded</div>
                    <?php } ?>
                  </div>
                    
                  <div class="form-group">
                    <label for="exampleInputFile">Episode Source</label>
                    <input type="file" name="source" id="source" class="form-control" accept="video/*">
                    <input type="hidden" name="duration" id="duration" >
                  </div>

                  <div class="gallery">
                    <?php if($episode->srt){ ?>
                      <a download="{{ $episode->srt_name }}" href="{{ $episode->srt }}">
                        <div class="desc">{{$episode->srt_name}}</div>
                      </a>
                      <div class="desc">Uploaded Subtitle</div>
                    <?php }else{ ?>
                      <div class="desc">No Subtitle Added</div>
                    <?php } ?>
                  </div>

                  <div class="form-group">
                    <label for="exampleInputFile">Subtitle</label>
                    <input type="file" name="srt" class="form-control" accept=".srt">
                  </div>


                  
                  </div>
                 
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Submit</button>
                  <a class="btn btn-danger" href="{{url($episode->redirect_url)}}">Back</a>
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
    <script>
       
    
    // var video_duration = 0;  //store duration
    // document.querySelectorAll('.audio').forEach(audio_item => {
    //     audio_item.addEventListener('canplaythrough', function(e){
    //         //add duration in the input field #duration
    //         video_duration = Math.round(e.currentTarget.duration);

    //         document.querySelectorAll('.duration').forEach(item => {
    //             item.value = video_duration;
    //         });

    //     });
    //     URL.revokeObjectURL(obUrl);
    // });

    // //when select a file, create an ObjectURL with the file and add it in the #audio element
    // var obUrl;

    // document.querySelectorAll('.source').forEach(item => {

    //     item.addEventListener('change', function(e) {
    //         var file = e.currentTarget.files[0];
    //         //check file extension for audio/video type
    //         if(file.name.match(/\.(avi|mp3|mp4|mpeg|ogg)$/i)){
    //             obUrl = URL.createObjectURL(file);

    //             document.querySelectorAll('.audio').forEach(item => {
    //                 item.setAttribute('src', obUrl);
    //             });
    //         }
    //     });
    // });

    var video_duration =0;  //store duration
    document.getElementById('audio').addEventListener('canplaythrough', function(e){
        //add duration in the input field #f_du
        video_duration = Math.round(e.currentTarget.duration);
        document.getElementById('duration').value = video_duration;
        URL.revokeObjectURL(obUrl);
    });

    //when select a file, create an ObjectURL with the file and add it in the #audio element
    var obUrl;
    document.getElementById('source').addEventListener('change', function(e){
        var file = e.currentTarget.files[0];
        //check file extension for audio/video type
        if(file.name.match(/\.(avi|mp3|mp4|mpeg|ogg)$/i)){
            obUrl = URL.createObjectURL(file);
            document.getElementById('audio').setAttribute('src', obUrl);
        }
    });

    </script>

    </section>
    @endsection

