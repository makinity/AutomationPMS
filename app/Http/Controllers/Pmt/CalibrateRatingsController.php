<?php

namespace App\Http\Controllers\Pmt;

use App\Http\Controllers\Controller;

class CalibrateRatingsController extends Controller
{
    public function index(){
        return view('pmt.calibrate-ratings');
    }
}
