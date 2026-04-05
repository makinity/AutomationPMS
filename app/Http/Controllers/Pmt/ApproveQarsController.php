<?php

namespace App\Http\Controllers\Pmt;

use App\Http\Controllers\Controller;

class ApproveQarsController extends Controller
{
    public function index(){
        return view('pmt.approve-qars');
    }
}
