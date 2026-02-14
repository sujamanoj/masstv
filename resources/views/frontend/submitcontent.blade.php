@extends('layouts.masterweb')

@section('title', 'MassTV')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
        <div class="iq-breadcrumb-one  iq-bg-over iq-over-dark-50" style="background-image: url({!!asset('public/assets/frontend/images/about-us/01.jpg')!!});">  
            <div class="container-fluid"> 
                <div class="row align-items-center">
                    <div class="col-sm-12">
                        <nav aria-label="breadcrumb" class="text-center iq-breadcrumb-two">
                            <h2 class="title">Submit Your Content</h2>
                            <ol class="breadcrumb main-bg">
                                <li class="breadcrumb-item"><a href="{{url('/index')}}">Home</a></li> 
                                <li class="breadcrumb-item active">Submit Your Content</li>
                            </ol>
                        </nav>
                    </div>
                </div> 
            </div>
        </div>

        <!-- Main container -->  
        
        <main id="main" class="site-main">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-sm-12">

                        <div class="wrapper">

                            <form action="{{ url('uploadvideoweb') }}" method="post" enctype="multipart/form-data">
                              @csrf
                                <div class="contact-form contact-style">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="cfield">
                                                <span class="wpcf7-form-control-wrap your-name">
                                                    Title: <input type="text" name="title" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false" placeholder="Title" required>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="cfield">
                                                <span class="iq-custom-select manage-dd">
                                                    Category: <select name="category" class="form-control pro-dropdown" required>
                                                                <?php foreach($category as $cat) { ?>
                                                                 <option value="{{$cat->name}}">{{$cat->name}}</option>
                                                                 <?php } ?>
                                                              </select>
                                                    <!--<input type="text" name="category" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false" placeholder="Category">-->
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="cfield">
                                                <span class="wpcf7-form-control-wrap tel-478">
                                                   Thumbnail:  <input type="file" name="thumb" value="" size="40" maxlength="140" required minlength="10" class="wpcf7-form-control wpcf7-text wpcf7-tel wpcf7-validates-as-required wpcf7-validates-as-tel" aria-required="true" aria-invalid="false" placeholder="Thumbnail">
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="cfield">
                                                <span class="wpcf7-form-control-wrap your-email">
                                                   Video: <input type="file" name="source" value="" size="40" required class="wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-required wpcf7-validates-as-email" aria-required="true" aria-invalid="false" placeholder="Video">
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="cfield">
                                                <span class="wpcf7-form-control-wrap your-message">
                                                   Subtitle:  <input type="file" name="subtitle" value="" required size="40" class="wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-required wpcf7-validates-as-email" aria-required="true" aria-invalid="false" placeholder="Subtitle">
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="cfield">
                                                <span class="wpcf7-form-control-wrap your-message">
                                                   Description:  <textarea type="text" name="description" value="" required size="40" class="wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-required wpcf7-validates-as-email" aria-required="true" aria-invalid="false" placeholder="Descriotion"></textarea>
                                                </span>
                                            </div>
                                        </div>
                                         <div class="col-md-12">
                                            <div class="cfield">
                                                <span class="wpcf7-form-control-wrap your-message">
                                                   Tags:  <input type="text" name="tags" value="" size="40" required class="wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-required wpcf7-validates-as-email" aria-required="true" aria-invalid="false" placeholder="Tags">
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <label><input type="checkbox" value="" onclick="disclaimer()" required>Accept Terms & Conditions.</label>
                                        </br><a href="{!!asset('public/assets/frontend/masstvTerms.docx')!!}">Terms & Aggrements.</a>
                                            </br><a href="{!!asset('public/assets/frontend/policy.pdf')!!}" target="_blank">Copyright Consents.</a>
                                        </div>
                                        </br>
                                        </br>
                                         
                                        <div class="col-md-12"></br>
                                            <button id="submit" name="submit" type="submit" value="Send" class="btn btn-hover iq-button">
                                                <span class="iq-btn-text-holder">Upload</span>
                                                <span class="iq-btn-icon-holder">
                                                    <i aria-hidden="true" class="ion ion-plus"></i>
                                                </span>
                                                <br>
                                            </button>
                                        </div>
                                        </div>
                                        </div>
                                        <div class="wpcf7-response-output" aria-hidden="true"></div></form>
                                    
                        </div>
                        
                    </div>
                </div>
            </div>
        </main>
        <!-- Main container end -->
    <script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
    
        <script type='text/javascript'>
            function disclaimer(){
               // alert("hi");
                       swal({
                            title: "ACCEPT TERM",
                            text: "By uploading your video, you are agreeing to MassTV's Terms and Agreements and copyright consents. Links are given below!",
                            type: "warning",
                            showCancelButton: true,
                            confirmButtonColor: "#48b246",
                            confirmButtonText: "Yes, accept it!",
                            cancelButtonText: "No, cancel please!",
                            closeOnConfirm: false,
                            closeOnCancel: false
                        }, function(isConfirm) {
                            if (isConfirm) {
                                swal("WOW!", "Please upload content.", "success");
                            } else {
                               swal({
                                    title: "OOPS!",
                                    text: "You are not allowed to upload content without accepting Terms & Conditions!",
                                    type: "error",
                                    confirmButtonText: "Ok"
                                }, function() {
                                    window.location = "https://masstv.app/";
                                });
                            }
                            });
                        }
                

        </script>
   @endsection