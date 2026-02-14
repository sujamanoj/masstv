@extends('layouts.master')

@section('title', 'Admin Upload Video')

@section('content')

<style>
.episodes_block { padding-left: 20px; }
.separate_episode { padding: 20px; }
.progress { position:relative; width:400px; border: 1px solid #ddd; padding: 1px; border-radius: 3px; }
.bar { background-color: #B4F5B4; width:0%; height:20px; border-radius: 3px; }
.percent { position:absolute; display:inline-block; top:3px; left:48%; }
</style>
 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Admin Upload Video</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
              <li class="breadcrumb-item"><a href="{{ url('webserieslist') }}">Web Series</a></li>
              <li class="breadcrumb-item active">Upload Video</li>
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
                <h3 class="card-title">Admin Upload Web Series</h3>
                
              </div>

              <form action="{{ url('savewebseries') }}" method="post" enctype="multipart/form-data">
                  @csrf
                <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">Title</label>
                    <input type="text" name="title" class="form-control">
                  </div>

                  <div class="form-group">
                    <label for="exampleInputEmail1">Season</label>
                    <input type="text" name="season" class="form-control" value="S1" readonly="readonly">
                  </div>
                 
                  <div class="form-group">
                  <label for="exampleInputFile">Banner</label>
                  <input type="file" name="thumb" class="form-control">
                  </div>
                  
                  <div class="form-group">
                    <label for="exampleInputFile">Season Description</label>
                    <input type="text" name="subtitle" class="form-control">
                  </div>

                  <div class="form-group">
                    <label for="exampleInputFile">Tags</label>
                    <input type="text" name="tags" class="form-control">
                  </div>

                  <div class="form-group">
                      <label >Episodes</label>
                      <a id="add_more_episode" href ="javascript:void(0);" style="float:right;cursor: pointer;">+Add More</a>

                  </div>
                    <div class="episodes_block">
                      <div data-episode_id="1" class="episode_item">
                        <div class="form-group">
                          <label for="exampleInputFile">E1</label>
                        </div>
                        <div class="separate_episode">
                          <div class="form-group">
                            <label for="exampleInputFile">Episode</label>
                            <input type="file" name="episode_array[0][episode]" id="fup" class="episode_file form-control">
                            <input type="hidden" class="duration" name="episode_array[0][duration]" id="f_du" size="5" value="0" />
                            <audio class="audio" ></audio>
                          </div>
                         
                          <div class="form-group">
                            <label for="exampleInputFile">Subtitle</label>
                            <input type="file" name="episode_array[0][srt]" class="form-control">
                          </div>
                        </div>
                      </div>
                    </div>
                  

                </div>
                <!-- <div class="form-group">
                    <div class="progress" style="margin-left: 10px;">
                        <div class="bar"></div >
                        <div class="percent">0%</div >
                    </div>
                    <div id="status"></div>
                </div> -->
             
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Submit</button>
                   <a class="btn btn-danger" href="{{url('webserieslist')}}">Back</a>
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7/jquery.js"></script>
<!-- <script src="http://malsup.github.com/jquery.form.js"></script> -->
<script>

    var episode_index = 0;
    var episode_name  = 1;
    function fileInputHtml(){
        episode_index = episode_index + parseInt(1);
        episode_name  = episode_name + parseInt(1);
        
        var filehtml =  '<div data-episode_id = "'+episode_name+'" class="episode_item" >'+
                            '<div class="form-group">'+
                                '<label class="episode_number" for="exampleInputFile">E'+episode_name+'</label>'+
                                '<a class="remove_episode" href ="javascript:void(0);" style="float:right;cursor: pointer;">-Remove</a>'+
                            '</div>'+
                            '<div class="separate_episode">'+
                                '<div class="form-group">'+
                                    '<label for="exampleInputFile">Episode</label>'+
                                    '<input type="file" name="episode_array['+episode_index+'][episode]" id="fup" class="episode_file form-control">'+
                                    '<input type="hidden" name="episode_array['+episode_index+'][duration]" id="f_du" size="5" value="0" /><br>'+
                                    '<audio class="audio" ></audio>'+
                                '</div>'+

                                '<div class="form-group">'+
                                    '<label for="exampleInputFile">Subtitle</label>'+
                                    '<input type="file" name="episode_array['+episode_index+'][srt]" class="form-control">'+
                                '</div>'+
                            '</div>'+
                        '<div>';

        return filehtml;
   }

    $('#add_more_episode').click(function(e){
        $('.episodes_block').append(fileInputHtml());
    });

    $('body').on('click','.remove_episode',function(e){
        var $this           = $(this);
        var episode_id      = $this.parent().parent().attr('data-episode_id');
        var total_episodes  = $('.episode_item').length;


        $("body .episode_item").each(function(){
            var current_episode = $(this).attr('data-episode_id');

            if(current_episode > episode_id){
                current_episode_value = current_episode -parseInt(1);
                $(this).attr('data-episode_id',current_episode_value);
                $(this).find('.episode_number').html('E'+current_episode_value);
            }
        });
        
        $this.parent().parent().remove();
        episode_name = episode_name - parseInt(1);

    });

    // Code to get duration of audio /video file before upload - from: http://coursesweb.net/

    //register canplaythrough event to #audio element to can get duration
    var f_duration = 0;  //store duration
    // $(document).on('canplay canplaythrough',".audio",function(){
    $('body').on('canplay canplaythrough','.audio',function(e){
        // document.getElementById('audio').addEventListener('canplaythrough', function(e){
        //add duration in the input field #f_du

        f_duration = Math.round(e.currentTarget.duration);
        console.log(f_duration);
        $(this).parent().find('.duration').attr('value',f_duration);
        // document.getElementById('f_du').value = f_duration;
        URL.revokeObjectURL(obUrl);
        f_duration = 0;
    });

    //when select a file, create an ObjectURL with the file and add it in the #audio element
    var obUrl;
    $(document).on('change','.episode_file',function(e){
    // document.getElementById('episode_file').addEventListener('change', function(e){
        var file = e.currentTarget.files[0];
        //check file extension for audio/video type
        if(file.name.match(/\.(avi|mp3|mp4|mpeg|ogg)$/i)){
            obUrl = URL.createObjectURL(file);
            $(this).parent().find('.audio').attr('src',obUrl);
            // document.getElementById('audio').setAttribute('src', obUrl);
        }
    });

    
       
    
</script>


      
    </section>
    @endsection