@extends('layouts.lms-master')

@section('title','Peerless Hospitals | View Feedback')

@section('content')

<section class="content">
    <div class="container-fluid" style="padding-top: 20px;">

        <div class="card"> 
            <div class="card-header">
                <h3>View Feedback                    
                    <!---<a href="{{url('CMS/Testimonial-Add')}}" class="btn btn-custom" style="float: right;"><i class="fa-solid fa-circle-plus"></i> ADD NEW</a>
                    <button type="button" class="btn btn-custom" style="float: right;" data-toggle="modal" data-target="#categorymodal"><i class="fa-solid fa-circle-plus"></i> ADD CATEGORY</button>--->
                </h3>
                
            </div>
            <div class="card-body">
              <div class="col-12">
                <form action="{{url('/View-Feedback')}}" method="POST">
                  @csrf
                <div class="row justify-content-start gap-3" style="margin-bottom: 20px;">

                  <div class="col-3">                        
                  <label style="padding-top:5px; margin-right:10px; width:120px"> From Date:</label>
                  <input type="text"   class="form-control" id="from_date" name="from_date" placeholder="Enter the From-Date"   value="{{date('d-m-Y',strtotime($Start))}}"  autocomplete="off">                          
                  </div>      
                   
                   <div class="col-3">                              
                      <label style="padding-top:5px; margin-right:10px;width:100px"> To Date:</label>
                      <input type="text"   class="form-control" id="to_date" name="to_date" placeholder="Enter the To-Date"   value="{{date('d-m-Y',strtotime($End))}}"   autocomplete="off">                                
                   </div> 
               
                   

                   <div class="col-2 ">  
                  <button type="submit" value="Add" class="btn btn-custom px-3" name="add_payment" id="add_payment"  style="float:right; margin-top:35px" >Search</button>  
                   </div>

              </div>
            </form>
              </div>

              <div class="card-body">
                <table id="example1" class="table table-bordered table-hover">
                    <thead>
                        <tr>
                        <th>SLN</th>
                        <th>Name</th>
                        <th>Contact/Email Id</th>
                        <th>Subject</th>
                        <th>Service</th>                        
                        <th>Rank</th>                        
                        <th>Feedback</th>                        
                        {{-- <th>Action</th>                         --}}
                        </tr>
                    </thead>
                 <tbody> 
                  @php
                    $i=1;
                  @endphp  
                  @foreach ($Contact_Data as $data) 
                  @php
                    $Testi_Id=Crypt::encrypt($data->id);
                    //$Content=@limitWords($data->description,20);
                  @endphp                   
                                       
                  <tr>
                    <td>{{$i}}</td>
                    <td>{{$data->full_name}}</td>
                    <td>
                      <i class="fa-solid fa-phone-volume" style="color: #02f760;"></i> {{$data->contact}}<br>
                      <i class="fa-solid fa-envelope-open-text" style="color: #011c4b;"></i> {{$data->mail_id}}
                    </td>
                    <td>{{$data->subject}}</td>                    
                    <td>{{$data->service}}</td>                    
                    <td>{{$data->rank}}</td>                    
                    <td>{{ $data->message }}</td>                    
                    {{--<td>
                       
                      <i class="fa-solid fa-comment-dots" class="commenticon" style="color: #f75008;" title="Previous Call History"></i>
                    </td>--}}
                  </tr>
                  @php
        $i++;
    @endphp
                  @endforeach
                  
                </tbody>
                </table> 
                

            </div>

        </div>



    </div>
</section>
    
@section('script')
<script nonce="{{ csp_nonce() }}">
    $(function () {
      $("#example1").DataTable({
        "responsive": true,
          "lengthChange": false,
          "autoWidth": false,
          "searching": false,
        "buttons": [ "csv", "excel"]
         // "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
      }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
      $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
      });
    });
  </script>

<script nonce="{{ csp_nonce() }}">
  $(function() {
  $( "#from_date" ).datepicker({
  changeMonth: true,
  changeYear: true,
  dateFormat: 'dd-mm-yy', 
  yearRange: '1800 :{{date('Y')}}',
   maxDate: 0,
  });
  });
  
  
  $(function() {
  $( "#to_date" ).datepicker({
  changeMonth: true,
  changeYear: true,
  dateFormat: 'dd-mm-yy', 
  yearRange: '1800 :{{date('Y')}}',
   maxDate: 0
  });
  });
  
  </script>




@endsection
@endsection