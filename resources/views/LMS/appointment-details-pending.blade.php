@extends('layouts.lms-master')

@section('title','Peerless Hospitals | View Pending Appointment Bookings')

@section('content')


<!----View Bill Modal------>
<!----View Modal------>
<div class="modal fade" id="view_Modal" >

    <div class="modal-dialog modal-dialog-centered modal-md" >
    
        <div class="modal-content">
    
        <div class="modal-header">
    
    <h5 class="modal-title" id="exampleModalLabel">Update Payment Details</h5>
    
    <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="close_call_modal">
    
      <span aria-hidden="true">&times;</span>
    
    </button>
    
    </div>
    <form id="complete_pay" method="POST">
        @csrf
    <div class="modal-body">
    
    <div class="row justify-content-center gap-3" style="margin-bottom: 20px;">
    
    <div class="col-12  ">                        
    <label > Patient Name:</label><span id="details_span1" style="padding-left:15px;"></span>(<span id="details_span2"></span>)
    <input type="hidden"   class="form-control" id="t_id" name="t_id" placeholder="Patient ID"   autocomplete="off" readonly>                          
    </div>  
    
    <div class="col-12  ">                        
    <label style="padding-top:5px;"> Transaction ID:</label><span class="text-danger">*</span>
    <input type="text"   class="form-control" id="transaction_id" name="transaction_id" placeholder="Enter the Transaction Id"  autocomplete="off">                          
    <span class="text-danger error-text transaction_id_error"></span>
</div>   
    
    <div class="col-12  ">                        
                  <label style="padding-top:5px; "> Payment Date:</label><span class="text-danger">*</span>
                  <input type="text"   class="form-control" id="pay_date" name="pay_date" placeholder="Enter the Payment Date"  autocomplete="off">                          
                  <span class="text-danger error-text pay_date_error"></span>
                </div>
    
                  <div class="col-12  ">                        
                  <label style="padding-top:5px;"> Remarks:</label>
                  <textarea class="form-control" id="message" name="message" placeholder="Write Your Remark" maxlength='255' rows="3" style="height: 115px;" ></textarea>
    
                  </div>
    </div>
    
    </div>
    
    <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal" id="close_call_modal1">Close</button>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
    </div>
    
</form>
    </div>
    
    </div>
            
            <!----View Modal Ends---->













<section class="content">
    <div class="container-fluid" style="padding-top: 20px;">

        <div class="card"> 
            <div class="card-header">
                <h3>View Pending Appointment Bookings                    
                    <!---<a href="{{url('CMS/Testimonial-Add')}}" class="btn btn-custom" style="float: right;"><i class="fa-solid fa-circle-plus"></i> ADD NEW</a>
                    <button type="button" class="btn btn-custom" style="float: right;" data-toggle="modal" data-target="#categorymodal"><i class="fa-solid fa-circle-plus"></i> ADD CATEGORY</button>--->
                </h3>
                
            </div>
            <div class="card-body">
              <div class="col-12">
                <form action="{{url('/View-Pending-Booking')}}" method="POST">
                  @csrf
                <div class="row justify-content-start gap-3" style="margin-bottom: 20px;">

                  <div class="col-3">                        
                  <label style="padding-top:5px; margin-right:10px; width:120px"> From Date:</label>
                  <input type="text"   class="form-control" id="from_date" name="from_date" placeholder="Enter the From-Date"   value="{{date('d-m-Y',strtotime($Start))}}" autocomplete="off">                          
                  </div>      
                   
                   <div class="col-3">                              
                      <label style="padding-top:5px; margin-right:10px;width:100px"> To Date:</label>
                      <input type="text"   class="form-control" id="to_date" name="to_date" placeholder="Enter the To-Date"   value="{{date('d-m-Y',strtotime($End))}}" autocomplete="off">                                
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
                        <th>Action</th> 
                        </tr>
                    </thead>
                 <tbody> 
                  @php
                    $i=1;
                  @endphp  
                  @foreach ($Contact_Data as $data)
					 
					 
                  @php
                    $call_Id=Crypt::encrypt($data->temp_id); 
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
                      
                      @if($data->sex!=NULL)
                      <b>Gender</b>: {{$data->sex}}<br>
                      @endif
						@if($data->date_of_birth!=NULL)
                      <b>DOB</b>: {{date('d-F-Y',strtotime($data->date_of_birth))}}<br> 
                      @endif 
                      
                       
                      
                     


                    </td>
                    <td>   
                        <b>{{$data->dept}}</b><br>                     
                        <i class="fa-solid fa-user-doctor"></i> {{$data->doctor_name}}
                      </td>
                    <td>Rs. {{$data->booking_amount}}</td>                    
                    <td>{{ date('d-F-Y',strtotime($data->appointment_date))}}</td>                    
                    {{-- <td>
                        <b>Transaction ID : </b>Rs. {{ $data->transaction_id}}<br>
                        <b>Payment Date : </b>{{ date('d-F-Y',strtotime($data->payment_date))}}<br>
                    </td> --}}                    
                    <td>
                        <i class="fa-solid fa-indian-rupee-sign checkicon" data-toggle="modal" data-target="#view_Modal"  style="color:green; cursor:pointer;margin-left:10px;" title="Update Payment Details" id="{{$call_Id}}"></i>
                    </td> 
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
		  stateSave: true,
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
   maxDate: 0,
  });
  });
  
  
  $(function() {
  $( "#pay_date" ).datepicker({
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
$(document).ready(function() {
    $('#pay_date').keydown(function(event) {
        event.preventDefault();  // Prevent all keypresses
    });
});


  
  </script>

  <script nonce="{{ csp_nonce() }}">

$(document).ready(function(){
  $("#example1").on('click',".checkicon",function(){
      let id=$(this).attr('id');
      //$('#view_Modal').modal('show');
      get_call_modal(id);
  });
});



  function get_call_modal(per)
  {
    var id=per;
    $.ajax({
      url:'{{url("/get_incomplete_pay")}}',
      type:'get',
      data:{
        id:id,
        _token:'{{csrf_token()}}'
      },
      success:function(res)
      {        
        $("#details_span1").html(res.Call.patient_name);          
        $("#details_span2").html(res.Call.temp_id);          
        $("#t_id").val(res.Call.temp_id);          
      }
    });
  }
  
  </script>
  
  
  <script nonce="{{ csp_nonce() }}">
    $('#complete_pay').submit(function(e)
  {
      e.preventDefault();
      $.ajax({
          url:'{{url("/update-payment")}}',
      type:'POST',
      data:new FormData(this),
      cache:false,
      processData:false,
      contentType:false,
      beforeSend:function()
  {
      $(document).find('span.error-text').text('');
  },
      success:function(res)
      {
        //console.log(res);
        if(res.status==1)
        {
            $.each(res.error,function(prefix,val)
            {
                $('span.'+prefix+'_error').text(val[0]);
            });
        }
      else if(res.status==2)
          {
            Swal.fire({
                  icon: 'error',
                  title: 'Error',
                  text: 'No Slots Available.',
                  showConfirmButton:false,
                  timer:2500,
                  }).then(function() {
                  //window.location.href='{{url("/View-Pending-Booking")}}';
                  modal_Close_edit();
                  });
          }
        else
        {
          Swal.fire({
                  icon: 'success',
                  title: 'Success',
                  text: 'Data Successfully Submitted.',
                  showConfirmButton:false,
                  timer:2500,
                  }).then(function() {
                  window.location.href='{{url("/View-Pending-Booking")}}';
                  //modal_Close_edit();
                  });
        } 
      }
      });
  });
      </script>
<script nonce="{{ csp_nonce() }}">

$(document).ready(function(){
  $("#close_call_modal").click(function(){
    modal_Close_edit();
  });
});
$(document).ready(function(){
  $("#close_call_modal1").click(function(){
    modal_Close_edit();
  });
});



    function modal_Close_edit()
    {
        $("#transaction_id").val('');
          $("#pay_date").val('');
          $("#message").val('');          
          $('.error-text').text('');
      $('#view_Modal').modal('hide');
    }
  </script>

@endsection
@endsection