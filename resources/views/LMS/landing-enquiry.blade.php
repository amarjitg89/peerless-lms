@extends('layouts.lms-master')

@section('title','Peerless Hospitals | View Landing Page Enquiry')

@section('content')


<!------ Call Modal---------->
<div class="modal fade" id="call_modal" >
  <div class="modal-dialog modal-dialog-centered modal-md " >
    <div class="modal-content">
      <div class="modal-header">

        <h5 class="modal-title" id="exampleModalLabel">Call Update</h5>
        
        <button type="button" class="close close_call_modal" data-dismiss="modal" aria-label="Close">
        
          <span aria-hidden="true">&times;</span>
        
        </button>
        
        </div>
        <form action="#" id="updcall" method="POST">
          @csrf
        <div class="modal-body">
        
        <div class="row justify-content-center gap-3" style="margin-bottom: 20px;">
        
        <div class="col-12 ">                        
        <label style="margin-bottom: 0px;">Name:</label><span id="name_div" style="padding-left:7px;"></span>
        <input type="hidden"   class="form-control" id="sln" name="sln" >                          
        <input type="hidden"   class="form-control" id="name" name="name" >                          
        <input type="hidden"   class="form-control" id="email_id" name="email_id" >                          
        <input type="hidden"   class="form-control" id="mobile_number" name="mobile_number">
        <input type="hidden"   class="form-control" id="form_type" name="form_type" value="Landing Page">
        </div>  
        
        <div class="col-12 mb-1 ">                        
        <label style="margin-bottom: 0px;"> Phone Number : </label> <span id="mob_div" style="padding-left:7px;"></span>
          
        </div>  
         
        
        <div style="border-bottom: 1px solid grey;" class=" col-12 mb-3 "></div>
         
        <div class="col-12 mb-2 ">                        
        <label class="form-label fw-bold color2 mb-1">Lead Status:</label><span class="text-danger"></span>
        <select class="form-select form-control rounded-2" id="lead_status" name="lead_status">
         <option value="">Select Option</option>
        <option value="Open">Open </option>
        <option value="Converted">Converted </option>
        <option value="Qualified">Qualified </option>
        <option value="Wrong Number">Wrong Number </option>
        <option value="Junk">Junk </option>
        <option value="No Response">No Response </option>
        <option value="Closed">Closed </option>
        </select>
        <span class="text-danger error-text lead_status_error"></span>
        </div>
        
        <div class="col-12 mb-2 ">                        
        <label class="form-label fw-bold color2 mb-1">Issue:</label><span class="text-danger">*</span>
        <input type="text"   class="form-control" id="issue_status" name="issue_status" placeholder="Enter Issue"  autocomplete="off" >                          
        
        <span class="text-danger error-text issue_status_error"></span>
        </div>   
        
        <div class="col-12 mb-2 ">                        
        <label class="form-label fw-bold color2 mb-1">Response:</label><span class="text-danger">*</span>
        <input type="text"   class="form-control" id="res_status" name="res_status" placeholder="Enter Response"  autocomplete="off" >                          
        <span class="text-danger error-text res_status_error"></span>
        </div>   
        
        
                <div class="col-12 mb-2 ">                       
                <label style="padding-top:5px;"> Remarks:</label>
                <textarea class="form-control" id="call_message" name="call_message" placeholder="Write Your Remark"  rows="3" style="height: 115px;" ></textarea>
        
                </div>
        </div>
        
        </div>
        
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary close_call_modal" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary" id="btn_div">Update</button>
         </div>

        </form>
  </div>
  </div>
</div>


<!----Call History------->
<div class="modal fade" id="call_history_modal" >

	<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-md" >
			<div class="modal-content">

				<div class="" id="details_phone_div"></div>


			</div>
	</div>

</div>








<section class="content">
    <div class="container-fluid" style="padding-top: 20px;">

        <div class="card"> 
            <div class="card-header">
                <h3>View Landing Page Enquiries                    
                    <!---<a href="{{url('CMS/Testimonial-Add')}}" class="btn btn-custom" style="float: right;"><i class="fa-solid fa-circle-plus"></i> ADD NEW</a>
                    <button type="button" class="btn btn-custom" style="float: right;" data-toggle="modal" data-target="#categorymodal"><i class="fa-solid fa-circle-plus"></i> ADD CATEGORY</button>--->
                </h3>
                
            </div>
            <div class="card-body">
              <div class="col-12">
                <form action="{{url('/View-Landing')}}" method="POST">
                  @csrf
                <div class="row justify-content-start gap-3" style="margin-bottom: 20px;">

                  <div class="col-2">                        
                  <label style="padding-top:5px; margin-right:10px; width:120px"> From Date:</label>
                  <input type="text"   class="form-control" id="from_date" name="from_date" placeholder="Enter the From-Date"   value="{{ $Start ? date('d-m-Y',strtotime($Start)) : ''}}"  autocomplete="off">                          
                  </div>      
                   
                   <div class="col-2">                              
                      <label style="padding-top:5px; margin-right:10px;width:100px"> To Date:</label>
                      <input type="text"   class="form-control" id="to_date" name="to_date" placeholder="Enter the To-Date"   value="{{ $End ? date('d-m-Y', strtotime($End)) : '' }}"  autocomplete="off">                                
                   </div> 
					
					<div class="col-2">                              
                    <label style="padding-top:5px; margin-right:10px;width:100px"> Lead Status:</label>
                    <select class="form-select form-control" id="lstatus" name="lstatus">
                      <option value=""{{$status==NULL||$status==''?'selected':''}}>Select Option</option>
                      <option value="Open"{{$status=='Open'?'selected':''}}>Open </option>
                      <option value="Converted"{{$status=='Converted'?'selected':''}}>Converted </option>
                      <option value="Qualified"{{$status=='Qualified'?'selected':''}}>Qualified </option>
                      <option value="Wrong Number"{{$status=='Wrong Number'?'selected':''}}>Wrong Number </option>
                      <option value="Junk"{{$status=='Junk'?'selected':''}}>Junk </option>
                      <option value="No Response"{{$status=='No Response'?'selected':''}}>No Response </option>
                      <option value="Closed"{{$status=='Closed'?'selected':''}}>Closed </option>
                     </select>


                 </div>
					
					<div class="col-1" style="text-align: center;font-weight: bold;">
						<label style="padding-top:25px; margin-right:10px;width:100px"></label>
						-OR-
					</div>
					
					<div class="col-2">
						<label style="padding-top:5px; margin-right:10px;width:100px"> Contact:</label>
                      <input type="text" class="form-control" id="search_contact" name="search_contact" placeholder="Enter The Contact" value="{{$phone}}" autocomplete="off" maxlength="10">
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
                        <th>Lead Details</th>
                        <!--<th>Details</th>-->
                        <th>Department/Doctor's Name</th>
                        <th>Src,Med,Camp,Cont</th>
						<th>Lead Status</th>
						<th>Remark</th>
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
                    <td>
						{{$data->full_name}}<br>
						<i class="fa-solid fa-phone-volume" style="color: #02f760;"></i> {{$data->mobile_number}}<br>
                      <i class="fa-solid fa-envelope-open-text" style="color: #011c4b;"></i> {{$data->email_id}}<br>
                      <b>Age : </b> {{$data->age}}
					  </td>                    
                    <td>   
                      {{$data->dept_name}}<br>                     
                      @if($data->doct_name!='')
          <i class="fa-solid fa-user-doctor"></i> {{ucwords(strtolower($data->doct_name))}}<br>
          @endif
          @if($data->appoint_date!='' && $data->appoint_date!='0000-00-00' && $data->appoint_date!='1970-01-01')
                      <i class="fa-solid fa-calender-days"></i> {{date('d-m-Y',strtotime($data->appoint_date))}}
          @endif
                    </td>                                       
                    <td>
                        <b>Source : </b>{{ $data->source}}<br>
                        <b>Medium : </b>{{ $data->medium}}<br>
                        <b>Campaign : </b>{{ $data->campaign}}<br>
                        <b>Content : </b>{{ $data->content}}<br>
                    </td> 
					  <td>{{$data->status}}</td>
					  <td>{{ $data->last_remark}}</td>
                    <td>
                      <i class="fa-solid fa-phone callmod" data-toggle="modal" data-target="#call_modal" style="color: #01358e; cursor: pointer;" title="Call" id="{{$Testi_Id}}"></i>
                      <i class="fa-solid fa-comment-dots commenticon" data-toggle="modal" data-target="#call_history_modal" style="color: #f75008; margin-left:10px;cursor: pointer;" title="Previous Call History" id="{{Crypt::encrypt($data->mobile_number)}}"></i>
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

$(document).ready(function() {
    $('#search_contact').on('input', function() {
        this.value = this.value.replace(/[^0-9.]/g, ''); this.value = this.value.replace(/(\..*)\./g, '$1');
    });
});

$(document).ready(function(){
  $("#example1").on('click','.callmod',function(){
    let id=$(this).attr('id');
    //$("#call_modal").modal('show');
    get_call_modal(id);
  });
});

  </script>

<script nonce="{{ csp_nonce() }}">
  function get_call_modal(per)
  {
    var id=per;
    $.ajax({
      url:'{{url("get_landing_contact_data")}}',
      type:'get',
      data:{
        id:id,
        _token:'{{csrf_token()}}'
      },
      success:function(res)
      {
          $("#name_div").html(res.Call.full_name);
          $("#mob_div").html(res.Call.mobile_number);
          $("#name").val(res.Call.full_name);
          $("#mobile_number").val(res.Call.mobile_number);
          $("#email_id").val(res.Call.email_id);
          $("#lead_status").val(res.Call.status);
          /*$("#issue_status").val(res.Call.email_id);
          $("#res_status").val(res.Call.email_id);
          $("#call_message").val(res.Call.email_id);*/
          $("#sln").val(res.Call.id);
          if(res.Call.status=='Closed' || res.Call.status=='Converted' || res.Call.status=='Wrong Number' || res.Call.status=='Junk' || res.Call.status=='No Response')
          {
            $("#btn_div").hide();
          }
          
      }
    });
  }
  
  </script>
  
  <script nonce="{{ csp_nonce() }}">
    $("#updcall").submit(function(e)
  {
    e.preventDefault();  
    $.ajax({
      url:'{{url("/contact-call-log")}}',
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
        else
        {
          Swal.fire({
                  icon: 'success',
                  title: 'Success',
                  text: 'Data Successfully Submitted.',
                  showConfirmButton:false,
                  timer:2500,
                  }).then(function() {
                  window.location.reload();
                  modal_Close_edit();
                  });
        } 
      }
    });
  });
  </script>
  
  <script nonce="{{ csp_nonce() }}">

$(document).ready(function(){
$(".close_call_modal").click(function(){
  modal_Close_edit();
});
});


    function modal_Close_edit()
    {
        $("#name").val('');
          $("#mobile_number").val('');
          $("#email_id").val('');
          $("#lead_status").val('');
          $("#issue_status").val('');
          $("#res_status").val('');
          $("#call_message").val('');
          $('.error-text').text('');
      $('#call_modal').modal('hide');
    }
  </script>
  <script nonce="{{ csp_nonce() }}">
  $(document).ready(function() {
    $('#example1').on('click','.commenticon',function() {
        let per=$(this).attr('id'); 
        //$("#call_history_modal").modal('show');      
get_history(per);
    });
});
  function get_history(per)
  {
    var Mob=per;
    var From='Landing Page';
    $.ajax({
      url:'{{url("/prev-communication_landing")}}',
      type:'get',
      data:{
        Mob:Mob,
        From:From,
        _token:'{{csrf_token()}}'
      },
      success:function(res)
      {
        //console.log(res);
        $("#details_phone_div").html(res.htmlcont);
      }
    });
  }
    </script>






@endsection
@endsection