@extends('layouts.master')

@section('title', 'Admin Upload User Video')

@section('content')

<style>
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
            <h1 class="m-0">Admin Upload User Video</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
              <li class="breadcrumb-item"><a href="{{ url('usersvideo') }}">Admin Uploaded User Video</a></li>
              <li class="breadcrumb-item active">Upload User Video</li>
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
                <h3 class="card-title">Admin Upload User Video Form</h3>
                
              </div>

              <form action="{{ url('adminuploaduservideos') }}" method="post" enctype="multipart/form-data">
                  @csrf
                <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">Title</label>
                    <input type="text" name="title" class="form-control">
                  </div>
                 
                  <div class="form-group">
                    <label for="exampleInputFile">User</label>
                    <!--<input type="text" name="category" class="form-control">-->
                    <select class="form-control" id="sel11" name="user_id" required>
                        <option selected disabled>Please select user</option>
                        <?php foreach($user as $value){ ?>
                        <option value="{{$value->id}}">{{$value->name}}</option>
                        <?php } ?>
                      </select>
                    </div>
                    
                    <div class="form-group">
                    <label for="exampleInputFile">Category</label>
                    <!--<input type="text" name="category" class="form-control">-->
                    <select class="form-control" id="sel1" name="category">
                        <option selected disabled>Please select category</option>
                        <?php foreach($cat as $val){ ?>
                        <option value="{{$val->name}}">{{$val->name}}</option>
                        <?php } ?>
                      </select>
                    </div>
                    
                    <div class="form-group">
                    <label for="exampleInputFile">Thumbnail</label>
                    <input type="file" name="thumb" class="form-control" id="thumb" onchange="validateImage()">
                    </div>
                    <div class="form-group">
                    <label for="exampleInputFile">Source</label>
                    <input type="file" name="source" id="fup" class="form-control">
                    <input type="hidden" name="duration" id="f_du" size="5" /><br>
                   </div>
                   
                   <div class="form-group">
                    <label for="exampleInputFile">Subtitle</label>
                    <input type="file" name="srt" class="form-control" onchange="validateSrt()" id="srt">
                  </div>
                  
                   <div class="form-group">
                    <label for="exampleInputFile">Description</label>
                    <input type="text" name="subtitle" class="form-control">
                  </div>

                   <div class="form-group">
                    <label for="exampleInputFile">Tags</label>
                    <input type="text" name="tags" class="form-control">
                  </div>
                  </div>
                <!--  <div class="form-group">
                 <div class="progress" style="margin-left: 10px;">
                 <div class="bar"></div >
                 <div class="percent">0%</div >
              </div>
              <div id="status"></div>
              </div>
                </div> -->
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Submit</button>
                   <a class="btn btn-danger" href="{{url('usersvideo')}}">Back</a>
                </div>
              </form><audio id="audio"></audio>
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
       
// Code to get duration of audio /video file before upload - from: http://coursesweb.net/

//register canplaythrough event to #audio element to can get duration
var f_duration =0;  //store duration
document.getElementById('audio').addEventListener('canplaythrough', function(e){
  //add duration in the input field #f_du
  f_duration = Math.round(e.currentTarget.duration);
  document.getElementById('f_du').value = f_duration;
  URL.revokeObjectURL(obUrl);
});

//when select a file, create an ObjectURL with the file and add it in the #audio element
var obUrl;
document.getElementById('fup').addEventListener('change', function(e){
  var file = e.currentTarget.files[0];
  //check file extension for audio/video type
  if(file.name.match(/\.(avi|mp3|mp4|mpeg|ogg)$/i)){
    obUrl = URL.createObjectURL(file);
    document.getElementById('audio').setAttribute('src', obUrl);
  }
});
</script>
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7/jquery.js"></script>
<script src="http://malsup.github.com/jquery.form.js"></script>
<script>
(function() {

var bar = $('.bar');
var percent = $('.percent');
var status = $('#status');

$('form').ajaxForm({
    beforeSend: function() {
        status.empty();
        var percentVal = '0%';
        bar.width(percentVal)
        percent.html(percentVal);
    },
    uploadProgress: function(event, position, total, percentComplete) {
        var percentVal = percentComplete + '%';
        bar.width(percentVal)
        percent.html(percentVal);
    },
    complete: function(xhr) {
     bar.width("100%");
    percent.html("100%");
        status.html(xhr.responseText);
        window.location.href = 'http://tec24.in/androidtv/usersvideo';
    }
}); 

})();       
</script>
 <script>
          function validateImage(){
               var input = document.getElementById("thumb");
               var file = input.value.split("\\");
               var fileName = file[file.length-1];
               var res = fileName.split(".");
               var fileType = res[1];
              // alert(fileType);
               const validImageTypes = ['gif', 'jpeg', 'png', 'jpg', 'svg'];
                if (!validImageTypes.includes(fileType)) {
                  // alert("Invalid Format");
                   document.getElementById('thumb').value= null;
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

           function validateSrt(){
              var input = document.getElementById("srt");
               var file = input.value.split("\\");
               var fileName = file[file.length-1];
               var res = fileName.split(".");
               var fileType = res[1];
              // alert(fileType);
               const validImageTypes = ['srt'];
                if (!validImageTypes.includes(fileType)) {
                  // alert("Invalid Format");
                   document.getElementById('srt').value= null;
                    swal({
                    title: "OOPS!",
                    text: "Please use 'srt' for these subtitle formats!!",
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