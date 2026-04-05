<?php

namespace App\Http\Controllers\Pmt;

use App\Http\Controllers\Controller;

class PerformanceGapsController extends Controller
{
    public function index(){
        return view('pmt.performance-gaps');
    }
}
