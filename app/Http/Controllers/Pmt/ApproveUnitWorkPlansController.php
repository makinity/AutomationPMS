<?php

namespace App\Http\Controllers\Pmt;

use App\Http\Controllers\Controller;

class ApproveUnitWorkPlansController extends Controller
{
    public function index(){
        return view('pmt.approve-unit-work-plans');
    }
}
