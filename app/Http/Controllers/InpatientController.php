<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InpatientDetails;
use App\Models\InpatientPayment;
use Illuminate\Support\Facades\Crypt;

class InpatientController extends Controller
{
    public function index(Request $request)
    {
        if($request->from_date!='' && $request->to_date!='')
        {
            $Start=date('Y-m-d',strtotime($request->from_date));
            $End=date('Y-m-d',strtotime($request->to_date));
        }
        else
        {
            $Start=date('Y-m-d');
            $End=date('Y-m-d');
        }
        $From=$Start." 00:00:00";
        $To=$End." 23:59:59";
        $Contact_Data=InpatientPayment::whereBetween('created_at',[$From,$To])->where('payment_status','Confirmed')->orderBy('id','desc')->get();
        return view('LMS.inpatient-details',compact('Contact_Data','Start','End'));
    }

    public function bill_data(Request $request)
    {
        $temp_id=Crypt::decrypt($request->id);
        $Bill_Details=InpatientDetails::where('temp_ip_number',$temp_id)->where('type','Chargeable')->get();
        
        
        $Htmaldata=view('LMS.bill-modal',compact('Bill_Details'))->render();

        return response()->json(['htmlcont'=>$Htmaldata]);

    }

    public function payment_data(Request $request)
    {
        $temp_id=Crypt::decrypt($request->id);
        $Bill_Details=InpatientDetails::where('temp_ip_number',$temp_id)->where('type','Payment')->get();
        
        
        $Htmaldata=view('LMS.payment-modal',compact('Bill_Details'))->render();

        return response()->json(['htmlcont'=>$Htmaldata]);

    }
}
