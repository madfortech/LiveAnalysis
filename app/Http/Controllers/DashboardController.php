<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
 
    public function callback(Request $request)
    {
        $requestToken = $request->query('requestToken');

        if (!$requestToken) {
            return redirect('/');
        }

        $response = Http::withHeaders([
            'User-Agent' => 'Mozilla/5.0',
            'Content-Type' => 'application/json'
        ])->post(
            "https://developer.hdfcsky.com/oapi/v1/access-token?api_key=" . env('HDFC_API_KEY') . "&request_token=" . $requestToken,
            [
                "apiSecret" => env('HDFC_SECRET_KEY')
            ]
        );

        $data = $response->json();

        if (!isset($data['accessToken'])) {
            return response()->json($data);
        }

        // token save
        session(['hdfc_token' => $data['accessToken']]);

        return redirect('/dashboard');
    }
        
}