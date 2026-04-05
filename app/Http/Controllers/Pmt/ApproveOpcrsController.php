<?php

namespace App\Http\Controllers\Pmt;

use App\Http\Controllers\Controller;

class ApproveOpcrsController extends Controller
{
    public function index(){
        return view('pmt.approve-opcrs');
    }
}
