<div class="modal-header">

    <h5 class="modal-title" id="exampleModalLabel">Payment Details</h5>

    <button type="button" class="close" data-dismiss="modal" aria-label="Close">

      <span aria-hidden="true">&times;</span>

    </button>

  </div>

  <div class="modal-body">

           

            <div class="row">    

            <table id="example1" class="table table-bordered table-striped">







<thead>



<tr>

<th>SLN</th> 

<th>Bill Head</th> 

<th ><span style="float:right">Amount</span></th>


</tr>



</thead>



<tbody>
  @php
  $i=1;
@endphp                   
@foreach($Bill_Details as $pat)
    <tr>

        <td>{{$i}}</td>
        
        <td><b>{{$pat->bill_head}}</b><br></td>
        
          <td ><span style="float:right">Rs. {{$pat->paid_amount}}</span></td>
        
        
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