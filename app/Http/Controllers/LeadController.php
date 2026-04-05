<?php

namespace App\Http\Controllers;

use App\Models\TieUp;
use App\Models\Contact;
use App\Models\LeadLog;
use App\Models\Feedback;
use App\Models\LmsMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;

class LeadController extends Controller
{
    public function contactform(Request $request)
    {
        $Contact_Data=Contact::where('recieved_from','Contact Us Form');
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
        $Contact_Data=$Contact_Data->whereBetween('created_on',[$From,$To])->orderBy('created_on','desc')->get();
    return view('LMS.contact-details',compact('Contact_Data','Start','End'));
    }

    public function fetch_contact_data(Request $request)
    {
        $ID=Crypt::decrypt($request->id);
        $Call_Data=Contact::find($ID);
        $Data=[
            'Call'=>$Call_Data
        ];
        return response()->json($Data);
    }

    public function ins_contact_log(Request $request)
    {
        $Validator=Validator::make($request->all(),
        [
            'lead_status'=>'required',
            'issue_status'=>'required',
            'res_status'=>'required'
        ],
        [
            'lead_status.required'=>' * Please Select Lead Status.',
            'issue_status.required'=>' * Please Enter Issue.',
            'res_status.required'=>' * Please Enter Response.'
        ]
        );
        if($Validator->fails())
            {
            return response()->json(['status'=>1,'error'=>$Validator->errors()->toArray()]);
            }
            else{
                $Log=new LmsMaster;

                $Max_Id=LmsMaster::max('max_curr_val');
                //$Id=explode("/",$Max_Id);
                $New_PreId=$Max_Id+1;
                $New_Lead_Id="LM/".date('y')."/".str_pad($New_PreId, 5, '0', STR_PAD_LEFT);

                $Log->lead_id=$New_Lead_Id;
                $Log->max_curr_val=$New_PreId;
                $Log->full_name=$request->name;
                $Log->mobile_number=$request->mobile_number;
                $Log->email=$request->email_id;
                $Log->issue=$request->issue_status;
                $Log->response=$request->res_status;
                $Log->remarks=$request->call_message;
                $Log->call_date=date('Y-m-d H:i:s');
                $Log->created_from=$request->form_type;
                $Log->ip_address=$request->ip();
                $Log->created_by=Cookie::get('Unamelms');
                $Log->created_on=date('Y-m-d H:i:s');
                $Log->calender_year=date('Y');

                $Log->save();


                $Leadlog=new LeadLog;

                $Leadlog->phone_number=$request->mobile_number;
                $Leadlog->issue=$request->issue_status;
                $Leadlog->responce=$request->res_status;
                $Leadlog->remarks=$request->call_message;
                $Leadlog->created_by=Cookie::get('Unamelms');
                $Leadlog->created_on=date('Y-m-d H:i:s');

                $Leadlog->save();

                if($request->form_type=='Contact Form' || $request->form_type=='Enquiry Form' || $request->form_type=='International Enquiry Form')
                {
                    $Contact=Contact::find($request->sln);
                    $Contact->status=$request->lead_status;
                    $Contact->update();
                }

                if($request->form_type=='Tie Up Form')
                {
                    $tieup=TieUp::find($request->sln);
                    $tieup->status=$request->lead_status;
                    $tieup->update();
                }
                

                return response()->json(['status'=>0]);
            }
    }

    public function enquiryform(Request $request)
    {
        $Contact_Data=Contact::where('recieved_from','Enquiry Form');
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
        $Contact_Data=$Contact_Data->whereBetween('created_on',[$From,$To])->orderBy('created_on','desc')->get();
    return view('LMS.enquiry-details',compact('Contact_Data','Start','End'));
    }

    public function internationalform(Request $request)
    {
        $Contact_Data=Contact::where('recieved_from','International Enquiry Form');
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
        $Contact_Data=$Contact_Data->whereBetween('created_on',[$From,$To])->orderBy('created_on','desc')->get();
    return view('LMS.international-details',compact('Contact_Data','Start','End'));
    }

    public function feedbackform(Request $request)
    {
        $Contact_Data=Feedback::where('recieved_from','feedback_page');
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
        $Contact_Data=$Contact_Data->whereBetween('created_on',[$From,$To])->orderBy('created_on','desc')->get();
    return view('LMS.feedback-details',compact('Contact_Data','Start','End'));
    }


    public function tieupform(Request $request)
    {
        //$Contact_Data=TieUp::where('recieved_from','feedback_page');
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
        $Contact_Data=$Contact_Data=TieUp::whereBetween('created_on',[$From,$To])->orderBy('created_on','desc')->get();
    return view('LMS.tie-up-details',compact('Contact_Data','Start','End'));
    }

    public function get_call_log(Request $request)
    {
        $Mobile=Crypt::decrypt($request->Mob);
        $From_Section=$request->From;

        $Get_Details=LmsMaster::where('mobile_number',$Mobile)->where('created_from',$From_Section)->orderBy('id','desc')->get();
        
        $Cont=view('LMS.previous_call',compact('Get_Details'))->render();

          return response()->json(['htmlcont'=>$Cont]);
        
    }

    public function fetch_contact_data_tieup(Request $request)
    {
        $ID=Crypt::decrypt($request->id);        
        
            $Call_Data=TieUp::find($ID);
            $Data=[
                'Call'=>$Call_Data
            ];
        
        
        return response()->json($Data);
    }

}
