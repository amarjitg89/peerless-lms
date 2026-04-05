<div class="modal-header">

    <h5 class="modal-title" id="exampleModalLabel">View Call History</h5>
    
    <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="close_call_modal">
    
      <span aria-hidden="true">&times;</span>
    
    </button>
    
    </div>
    <div class="modal-body" style="height:500px; overflow-y:scroll;">
    
        <div class="row">
            @foreach($Get_Details as $det)
            <div class="col-12">
                <div class="card " >
                    <div class="card-header" style="background-color:#1b85b8">
                    <h3 class="card-title text-white"><b>{{date("d-F-Y h:ia",strtotime($det->call_date))}}</b></h3>
                    <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus text-white"></i>
                    </button>
                    </div>
    
                    </div>
    
                    <div class="card-body">
                    <h4 class="card-title"><b>Issue: </b>{{$det->issue}}</h4><br>
                    <h4 class="card-title"><b>Response: </b>{{$det->response}}</h4><br>
                    <h4 class="card-title"><b>Remarks: </b>{{$det->remarks}}</h4><br>
    
                    </div>
    
                </div>
    
            </div>
            @endforeach
        </div>
          
    </div>