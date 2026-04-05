<?php

namespace App\Http\Controllers;

use App\Models\AppointmentRequest;
use App\Models\Contact;
use App\Models\Feedback;
use App\Models\TieUp;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $Total_Con=Contact::where('recieved_from','Contact Us Form')->whereYear('created_on',date('Y'))->count();
        $Total_Con_Month=Contact::where('recieved_from','Contact Us Form')->whereYear('created_on',date('Y'))->whereMonth('created_on',date('m'))->count();
        $Total_Con_day=Contact::where('recieved_from','Contact Us Form')->whereDate('created_on',date('Y-m-d'))->count();

        $Total_Enq=Contact::where('recieved_from','Enquiry Form')->whereYear('created_on',date('Y'))->count();
        $Total_Enq_Month=Contact::where('recieved_from','Enquiry Form')->whereYear('created_on',date('Y'))->whereMonth('created_on',date('m'))->count();
        $Total_Enq_day=Contact::where('recieved_from','Enquiry Form')->whereDate('created_on',date('Y-m-d'))->count();

        $Total_Intl=Contact::where('recieved_from','International Enquiry Form')->whereYear('created_on',date('Y'))->count();
        $Total_Intl_Month=Contact::where('recieved_from','International Enquiry Form')->whereYear('created_on',date('Y'))->whereMonth('created_on',date('m'))->count();
        $Total_Intl_day=Contact::where('recieved_from','International Enquiry Form')->whereDate('created_on',date('Y-m-d'))->count();

        $Total_Feed=Feedback::where('contact','!=','')->whereYear('created_on',date('Y'))->count();
        $Total_Feed_Month=Feedback::where('contact','!=','')->whereYear('created_on',date('Y'))->whereMonth('created_on',date('m'))->count();
        $Total_Feed_Day=Feedback::where('contact','!=','')->whereDate('created_on',date('Y-m-d'))->count();

        $Total_Tieup=TieUp::where('phone_number','!=','')->whereYear('created_on',date('Y'))->count();
        $Total_Tieup_Month=TieUp::where('phone_number','!=','')->whereYear('created_on',date('Y'))->whereMonth('created_on',date('m'))->count();
        $Total_Tieup_Day=TieUp::where('phone_number','!=','')->whereDate('created_on',date('Y-m-d'))->count();

        $Total_Request=AppointmentRequest::where('mobile_number','!=','')->whereYear('created_at',date('Y'))->count();
        $Total_Request_Month=AppointmentRequest::where('mobile_number','!=','')->whereYear('created_at',date('Y'))->whereMonth('created_at',date('m'))->count();
        $Total_Request_Day=AppointmentRequest::where('mobile_number','!=','')->whereDate('created_at',date('Y-m-d'))->count();

        return view('LMS.dashboard',compact('Total_Con','Total_Con_Month','Total_Con_day','Total_Enq','Total_Enq_Month','Total_Enq_day','Total_Intl','Total_Intl_Month','Total_Intl_day','Total_Feed','Total_Feed_Month','Total_Feed_Day','Total_Tieup','Total_Tieup_Month','Total_Tieup_Day','Total_Request','Total_Request_Month','Total_Request_Day'));
    }
}
