<?php

namespace App\Http\Controllers\DeptHead;

use App\Http\Controllers\Controller;

class ConsolidateUnitPlansController extends Controller
{
    public function index(){
        return view('dept-head.consolidate-unit-plans');
    }
}
