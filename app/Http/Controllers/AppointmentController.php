<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Models\CurrentWeblevel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;

class AppointmentController extends Controller
{
    /* public function index(Request $request)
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
        if($request->type=='appointment_date')
        {
            $Contact_Data=Appointment::whereBetween('appointment_date',[$Start,$End]);
            $Type="appointment_date";
        }
        else
        {
            $Contact_Data=Appointment::whereBetween('created_on',[$From,$To]);
            $Type="created_on";
        }
        //$Contact_Data=$Contact_Data->leftJoin('patients_master', 'appointment_master.temp_id', '=', 'patients_master.temp_id');
        $Contact_Data=$Contact_Data->where('active','Yes')->where('status','Complete')->where('payment_status','Confirmed')->get();
        return view('LMS.appointment-details-complete',compact('Contact_Data','Start','End','Type'));
    } */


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

        $Contact_Data=DB::table('appointment_master')
        ->select('appointment_master.*', 'patients_master.date_of_birth', 'patients_master.sex')
        ->leftJoin('patients_master', 'appointment_master.temp_id', '=', 'patients_master.temp_id');


        if($request->type=='appointment_date')
        {
            $Contact_Data=$Contact_Data->whereBetween('appointment_master.appointment_date',[$Start,$End]);
            $Type="appointment_date";
        }
        else
        {
            $Contact_Data=$Contact_Data->whereBetween('appointment_master.created_on',[$From,$To]);
            $Type="created_on";
        }
        $Contact_Data=$Contact_Data->where('appointment_master.active','Yes')->where('appointment_master.status','Complete')->where('appointment_master.payment_status','Confirmed')->get();
        return view('LMS.appointment-details-complete',compact('Contact_Data','Start','End','Type'));
    }


    public function pending(Request $request)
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

        $Contact_Data=DB::table('appointment_master')
        ->select('appointment_master.*', 'patients_master.date_of_birth', 'patients_master.sex')
        ->leftJoin('patients_master', 'appointment_master.temp_id', '=', 'patients_master.temp_id');
        
        $Contact_Data=$Contact_Data->whereBetween('appointment_master.created_on',[$From,$To])->where('appointment_master.active','Yes')
        ->where(function ($query) {
            $query->where('appointment_master.status', '!=', 'Complete')
                  ->orWhereNull('appointment_master.status');
        })
        ->where(function ($query) {
            $query->where('appointment_master.payment_status', '!=', 'Confirmed')
                  ->orWhereNull('appointment_master.payment_status');
        })
        ->where('appointment_master.step3','1')->orderBy('appointment_master.temp_id','desc')->get();
        return view('LMS.appointment-details-pending',compact('Contact_Data','Start','End'));            
        //return dd($Contact_Data);            
        
    }

    public function incomplete_pay(Request $request)
    {
        $temp=Crypt::decrypt($request->id);
        $Details=Appointment::where('temp_id',$temp)->first();

        return response()->json(['Call'=>$Details]);
    }

    public function incomplete_pay_status(Request $request)
    {

$Validator=Validator::make($request->all(),
[
    'transaction_id'=>'required',
    'pay_date'=>'required'
],
[
    'transaction_id.required'=>' * Please Enter Transaction Id.',
    'pay_date.required'=>' * Please Enter Payment Date.'
    
]
);
if($Validator->fails())
            {
            return response()->json(['status'=>1,'error'=>$Validator->errors()->toArray()]);
            }
            else{

        $temp=$request->t_id;
        $Details=Appointment::where('temp_id',$temp)->first();


        $Get_Appointment=Appointment::where('status','Complete')->where('doctor_id',$Details->doctor_id)->where('appointment_date',$Details->appointment_date)->get();
        if(count($Get_Appointment)>0)
        {
            $remaining_slot=$Details->weblevel-count($Get_Appointment);
        }
        else{
            $remaining_slot=$Details->weblevel-1;
        }


        if($remaining_slot>0){

        $Details->status='Complete';
        $Details->payment_status='Confirmed';
        $Details->payment_mode='CCAVENUE';
        $Details->manual='1';
        $Details->updated_on=date('Y-m-d H:i:s');
        $Details->payment_date=date('Y-m-d',strtotime($request->pay_date));
        $Details->transaction_id=$request->transaction_id;
        $Details->remarks=$request->message;
        $Details->remain_slots=$remaining_slot;
        $Details->save();

        $Pet=Patient::where('temp_id',$temp)->first();
        $Pet->status='1';
        $Pet->updated_on=date('Y-m-d H:i:s');
        $Pet->save();


        $Doctorwise_Count=CurrentWeblevel::where('doctor_id',$Details->doctor_id)->where('appointment_date',$Details->appointment_date)->where('dept',$Details->dept)->count();
        

        if($Doctorwise_Count>0)
{
    $Doctorwise=CurrentWeblevel::where('doctor_id',$Details->doctor_id)->where('appointment_date',$Details->appointment_date)->where('dept',$Details->dept)->first();
    $currlevel=$Doctorwise->current_level-1;
    $Doctorwise->current_level=$currlevel;
    $Doctorwise->updated_on=date('Y-m-d H:i:s');
    $Doctorwise->save();
}
else{
    $App=Appointment::where('status','Complete')->where('doctor_id',$Details->doctor_id)->where('appointment_date',$Details->appointment_date)->first();
    $currlevel=$App->weblevel-1;
    $Log=new CurrentWeblevel;
    $Log->current_level=$currlevel;
    $Log->created_on=date('Y-m-d H:i:s');
    $Log->updated_on=date('Y-m-d H:i:s');
    $Log->doctor_id=$Details->doctor_id;
    $Log->appointment_date=$Details->appointment_date;
    $Log->dept=$Details->dept;
    $Log->save();
}



        if($Details->phone_number!="")
{
     $phonenumber=$Details->phone_number;
   //$phonenumber="8910841267";
   $msg="Appointment for ".ucwords(strtolower($Details->doctor_name))." is confirmed on ".date('d-m-Y',strtotime($Details->appointment_date)).", Booking No: ".$temp.", Name: ".ucwords(strtolower($Details->patient_name)).". Report half an hour earlier - PHHOSP";
   
   //file_get_contents("https://sms.bluwaves.in/sendsms/bulk.php?username=peerlesshos&password=56WZNSrO&type=TEXT&sender=PHHOSP&mobile=".$phonenumber."&message=".urlencode($msg)."&entityId=1701159204255036092&templateId=1707164577380961203");
  
}

return response()->json(['status'=>0]);
			}
		else
		{
			return response()->json(['status'=>2]);
		}
    }
			


}
}
