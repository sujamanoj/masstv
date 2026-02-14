@extends('layouts.master')

@section('title', 'User Analytics')

@section('content')
<style>
    table {
    display: block;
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
            <h1 class="m-0">User Analytics</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">User Analytics</li>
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
                <h3 class="card-title">User Analytics</h3>
                <a href="{{url('exportuseranalyticscsv')}}" style="float:right">Export CSV</a>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table class="table table-bordered" id="videotable">
                  <thead>
                    <tr>
                      <th style="width: 10px">#</th>
                      <th>Watch Start</th>
                      <th>Minutes watched</th>
                      <th>Total Views</th>
                      <th>Title</th>
                      <th>Filmhub SKU</th>
                      <th>Country of Watch</th>
                      <th>Unit Rate</th>
                      <th>Sales Currency</th>
                      <th>Final Revenue</th>
                      <th>Revenue currency</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $x = 1; ?> 
                     @foreach($details as $val) 
                    
                    <tr>
                      <td>{{$x++}}</td>
                      <td>{{$val->createdDate}}</td>
                      <td>{{$val->total_duration}}</td>
                      <td>{{$val->total_views}}</td>
                      <td>{{$val->title}}</td>
                      <td>Filmhub SKU</td>
                      <td>{{$val->from_country}}</td>
                      <td>0.20</td>
                      <td>USD</td>
                      <td>{{number_format(0.20 * $val->total_duration, 2);}}</td>
                      <td>USD</td>
                       <td><form action="#" method="POST">
                       <a class="btn btn-info btn-sm" href="{{ url('useranalyticsdetails',$val->analytics_id)}}">Details</a>
                       @csrf
                      </form></td>
                      
                     
                    </tr>
                     @endforeach
                  </tbody>
                  
                </table>
               
              </div>
              <button class="btn btn-success">Export to CSV file</button>
          </div>
        </div>
      </div>
      <!-- /.container-fluid -->
     
        <script>
      $(document).ready(function() {

       $('#videotable').DataTable();
      });

      function download_csv(csv, filename) {
        var csvFile;
        var downloadLink;

        // CSV FILE
        csvFile = new Blob([csv], {type: "text/csv"});

        // Download link
        downloadLink = document.createElement("a");

        // File name
        downloadLink.download = filename;

        // We have to create a link to the file
        downloadLink.href = window.URL.createObjectURL(csvFile);

        // Make sure that the link is not displayed
        downloadLink.style.display = "none";

        // Add the link to your DOM
        document.body.appendChild(downloadLink);

        // Lanzamos
        downloadLink.click();
    }

    function export_table_to_csv(html, filename) {
      var csv = [];
      var rows = document.querySelectorAll("table tr");
      
        for (var i = 0; i < rows.length; i++) {
        var row = [], cols = rows[i].querySelectorAll("td, th");
        
            for (var j = 0; j < cols.length; j++) 
                row.push(cols[j].innerText);
            
        csv.push(row.join(","));    
      }

        // Download CSV
        download_csv(csv.join("\n"), filename);
    }

    document.querySelector("button").addEventListener("click", function () {
        var html = document.querySelector("table").outerHTML;
      export_table_to_csv(html, "user-analytics.csv");
    });

    </script>
    </section>
    @endsection