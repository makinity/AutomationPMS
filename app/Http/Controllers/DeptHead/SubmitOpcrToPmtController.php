<?php

namespace App\Http\Controllers\DeptHead;

use App\Http\Controllers\Controller;

class SubmitOpcrToPmtController extends Controller
{
    public function index(){
        return view('dept-head.submit-opcr-to-pmt');
    }
}
