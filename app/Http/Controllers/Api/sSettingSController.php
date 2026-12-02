<?php

namespace App\Http\Controllers\Api;

use App\Models\Setting;
use App\Http\Controllers\Controller;
class sSettingSController extends Controller
{
    // sab settings fetch karne ke liye
    public function index()
    {
        $settings = Setting::orderBy('id', 'asc')->get();

        return response()->json([
            'status' => true,
            'data' => $settings
        ]);
    }
}
