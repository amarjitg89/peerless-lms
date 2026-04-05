<?php

namespace App\Http\Controllers;

use App\Models\Login;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cookie;

class LoginController extends Controller
{
    public function index()
    {
        if(Cookie::get('Unamelms')!==null)
        {
            return view('/LMS.welcome');
        }
        else
        {
        return view('/LMS.login');
        }
    }

    public function auth(Request $request)
    {
        $request->validate([
            'uname' => 'required',
            'pass' => 'required',            
            //'g-recaptcha-response' => 'required|captcha',
        ],
    [
        'uname.required'=>' * Username Is Required.',
        'pass.required'=>' * Password Is Required.',
        //'g-recaptcha-response.required'=>' * Please Check The Captcha.'
    ]
    );




        $Auth=new Login;

        $Username=$Auth->username=$request->uname;
        $Password=$Auth->password=$request->pass;       

        $Result=Login::where('username',$Username)                      
                      ->where('active','Yes')->get();
            if(isset($Result['0']->id))
            {
                if(Hash::check($Password,$Result['0']->password))
                {
                $min='1440';//======24 hours=====//
                Cookie::queue('Unamelms',$Result['0']->username,$min);
                Cookie::queue('Utypelms',$Result['0']->usertype,$min);

                return redirect('/Home');
                }
                else{
                    return redirect('/')->with('Error','Invalid Credentials.');
                }
            }
            else{
                return redirect('/')->with('Error','Invalid Credentials.');
            }
    }

    public function logout()
    {
        Cookie::expire('Unamelms');
        Cookie::expire('Utypelms');

        return redirect('/');
    }

     public function Pass()
    {
        //$pass="peerless@321";
        $pass="gCG4&aYFuKqd7aJF";
         $password = Hash::make($pass);
        return $password;
     }

    public function welcome()
    {
        return view('/LMS.welcome');
    }
}
