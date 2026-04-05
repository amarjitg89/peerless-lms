<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiRequestController extends Controller
{
    public function fetchDoctor()
    {
        $response = Http::get('https://peerless.wbbme.in/doctor');

        if ($response->successful()) {
            $data = $response->json(); // Assuming the response is JSON
            // Process the data
            return view('LMS.doctor_data', ['data' => $data]);
        } else {
            return response()->json(['error' => 'Failed to fetch doctor data'], 500);
        }
    }
}
