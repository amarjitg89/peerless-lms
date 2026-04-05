@extends('layouts.lms-master')

@section('title','Peerless Hospitals | View Appointment Bookings')

@section('content')


<!----View Bill Modal------>
<div class="modal fade" id="bill_Modal" >

    <div class="modal-dialog modal-dialog-centered modal-lg" >
    
        <div class="modal-content">
    
            <div id="bill_details">
    
    
    
            </div>
    
    </div>
    
    </div>
    
    </div>
            
            <!----View Modal Ends---->	
    <!----View Payment Modal1------>
    <div class="modal fade" id="pay_Modal" >
    
    <div class="modal-dialog modal-dialog-centered modal-lg" >
    
        <div class="modal-content">
    
            <div id="pay_details">
    
    
    
            </div>
    
    </div>
    
    </div>
    
    </div>
            
            <!----View Modal Ends---->













<section class="content">
    <div class="container-fluid" style="padding-top: 20px;">

        <div class="card"> 
            <div class="card-header">
                <h3>View Appointment Bookings                    
                    <!---<a href="{{url('CMS/Testimonial-Add')}}" class="btn btn-custom" style="float: right;"><i class="fa-solid fa-circle-plus"></i> ADD NEW</a>
                    <button type="button" class="btn btn-custom" style="float: right;" data-toggle="modal" data-target="#categorymodal"><i class="fa-solid fa-circle-plus"></i> ADD CATEGORY</button>--->
                </h3>
                
            </div>
            <div class="card-body">
              <div class="col-12">
                <form action="{{url('/View-Complete-Booking')}}" method="POST">
                  @csrf
                <div class="row justify-content-start gap-3" style="margin-bottom: 20px;">

                  <div class="col-3">                        
                  <label style="padding-top:5px; margin-right:10px; width:120px"> From Date:</label>
                  <input type="text"   class="form-control" id="from_date" name="from_date" placeholder="Enter the From-Date"   value="{{date('d-m-Y',strtotime($Start))}}" autocomplete="off">                          
                  </div>      
                   
                   <div class="col-3">                              
                      <label style="padding-top:5px; margin-right:10px;width:100px"> To Date:</label>
                      <input type="text"   class="form-control" id="to_date" name="to_date" placeholder="Enter the To-Date"   value="{{date('d-m-Y',strtotime($End))}}"  autocomplete="off">                                
                   </div> 
               
                   <div class="col-3   ">                              
                    <label style="padding-top:5px; margin-right:10px;width:100px"> Search Type:</label>
                    <select class="custom-select form-control-border select2bs4" id="type" name="type" >
                               <option value="created_on" {{$Type=="created_on"?'selected':''}}>Booking Date </option>
                               <option value="appointment_date" {{$Type=="appointment_date"?'selected':''}}>Appointment Date </option>
                               
                             </select>                              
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
                        <th>Patient ID</th>
                        <th>Name</th>
                        <th>Patient Details</th>
                        <th>Department/Doctor's Name</th>
                        <th>Appointment Fees</th>                        
                        <th>Appointment Date</th>                        
                        <th>Payment Status</th> 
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
                    <td>{{$data->temp_id}}</td>
                    <td>{{$data->patient_name}}</td>
                    <td>
                      <i class="fa-solid fa-phone-volume" style="color: #02f760;"></i> {{$data->phone_number}}<br>
                      @if ($data->uhid_no!=NULL)
                      <b>UHID NO. : </b> {{$data->uhid_no}}<br>
                      @endif
                      @php
                      //echo $Patcount=App\Models\Patient::where('temp_id',"'$data->temp_id'")->count();
                      //echo "'$data->temp_id'";
                     //echo  $Patcount1=App\Models\Patient::where('temp_id',"'$data->temp_id'")->tosql();                      
                      @endphp
                      
                      {{-- @if ($Patcount!=NULL) --}}
                      
                      
                      @if($data->sex!=NULL)
                      <b>Gender</b>: {{$data->sex}}<br>
                      @endif
						@if($data->date_of_birth!=NULL)
                      <b>DOB</b>: {{date('d-F-Y',strtotime($data->date_of_birth))}}<br> 
                      @endif 
                      
                      {{-- @endif --}}
                      


                    </td>
                    <td>   
                        {{$data->dept}}<br>                     
                        <i class="fa-solid fa-user-doctor"></i> {{$data->doctor_name}}
                      </td>
                    <td>Rs. {{$data->booking_amount}}</td>                    
                    <td>{{ date('d-F-Y',strtotime($data->appointment_date))}}</td>                    
                    <td>
                        <b>Transaction ID : </b>Rs. {{ $data->transaction_id}}<br>
                        <b>Payment Date : </b>{{ date('d-F-Y',strtotime($data->payment_date))}}<br>
                    </td>                    
                    {{-- <td>
                      <i class="fa-solid fa-file-invoice-dollar" style="cursor: pointer;" title="View Bill Details" onclick="bill_modal('{{$data->PMaster->temp_inpat_id}}')"></i>                      
                      <i class="fa-solid fa-money-bill-wave" style="cursor: pointer; margin-left:10px;" title="Previous Payment Details" onclick="payment_det_modal('{{$data->PMaster->temp_inpat_id}}')"></i>
                    </td> --}}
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
          "searching": true,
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

  $(document).ready(function() {
    $('#from_date').keydown(function(event) {
        event.preventDefault();  // Prevent all keypresses
    });
});

$(document).ready(function() {
    $('#to_date').keydown(function(event) {
        event.preventDefault();  // Prevent all keypresses
    });
});
  
  </script>

@endsection
@endsection