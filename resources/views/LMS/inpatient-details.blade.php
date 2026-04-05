@extends('layouts.lms-master')

@section('title','Peerless Hospitals | View Inpatient Deatails')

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
                <h3>View Inpatient Details                    
                    <!---<a href="{{url('CMS/Testimonial-Add')}}" class="btn btn-custom" style="float: right;"><i class="fa-solid fa-circle-plus"></i> ADD NEW</a>
                    <button type="button" class="btn btn-custom" style="float: right;" data-toggle="modal" data-target="#categorymodal"><i class="fa-solid fa-circle-plus"></i> ADD CATEGORY</button>--->
                </h3>
                
            </div>
            <div class="card-body">
              <div class="col-12">
                <form action="{{url('/View-Inpatient')}}" method="POST">
                  @csrf
                <div class="row justify-content-start gap-3" style="margin-bottom: 20px;">

                  <div class="col-3">                        
                  <label style="padding-top:5px; margin-right:10px; width:120px"> From Date:</label>
                  <input type="text"   class="form-control" id="from_date" name="from_date" placeholder="Enter the From-Date"   value="{{date('d-m-Y',strtotime($Start))}}"  autocomplete="off">                          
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
                        <th>Name</th>
                        <th>Patient Details</th>
                        <th>Doctor's Name</th>
                        <th>Admission Date</th>
                        <th>Total Amount</th>                        
                        <th>Last Payment</th>                        
                        <th>Action</th> 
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
                    <td>{{$data->PMaster->pat_name}}</td>
                    <td>
                      <i class="fa-solid fa-phone-volume" style="color: #02f760;"></i> {{$data->PMaster->mobile_number}}<br>
                      <b>IP Number</b>: {{$data->PMaster->ip_number}}<br>
                      <b>Age</b>: {{$data->PMaster->age}}<br>


                    </td>
                    <td>                        
                        <i class="fa-solid fa-user-doctor"></i> {{$data->PMaster->doc_name}}
                      </td>
                    <td>{{date('d-F-Y',strtotime($data->PMaster->admission_date))}}</td>                    
                    <td>Rs.{{ $data->PMaster->service_amount}}</td>                    
                    <td>
                        <b>Amount: </b>Rs. {{ $data->paid_amount}}<br>
                        <b>Date: </b>{{ date('d-F-Y',strtotime($data->payment_date))}}<br>
                    </td>                    
                    <td>
                      <i class="fa-solid fa-file-invoice-dollar billmod" data-toggle="modal" data-target="#bill_Modal" style="cursor: pointer;" title="View Bill Details" id="{{Crypt::encrypt($data->PMaster->temp_inpat_id)}}"></i>                      
                      <i class="fa-solid fa-money-bill-wave paymod" data-toggle="modal" data-target="#pay_Modal" style="cursor: pointer; margin-left:10px;" title="Previous Payment Details" id="{{Crypt::encrypt($data->PMaster->temp_inpat_id)}}"></i>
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

<script nonce="{{ csp_nonce() }}">

$(document).ready(function(){
  $("#example1").on('click',".billmod",function(){
      let id=$(this).attr('id');
      //$('#bill_Modal').modal('show');
  get_call_modal(id);
  });
});
 function get_call_modal(per)
  {
    var id=per;
    $.ajax({
      url:'{{url("/get_bill_data")}}',
      type:'get',
      data:{
        id:id,
        _token:'{{csrf_token()}}'
      },
      success:function(res)
      {
        //console.log(res);
        $("#bill_details").html(res.htmlcont);          
      }
    });
  }
  
  </script>
  
  
  <script nonce="{{ csp_nonce() }}">

$(document).ready(function(){
  $("#example1").on('click',".paymod",function(){
    let id=$(this).attr('id');
    //$("#pay_Modal").modal('show');
    get_history(id);
  });
});

  function get_history(per)
  {
    var Id=per;    
    $.ajax({
      url:'{{url("/payment-history")}}',
      type:'get',
      data:{
        id:Id,        
        _token:'{{csrf_token()}}'
      },
      success:function(res)
      {
        //console.log(res);
        $("#pay_details").html(res.htmlcont);
      }
    });
  }
    </script>


@endsection
@endsection