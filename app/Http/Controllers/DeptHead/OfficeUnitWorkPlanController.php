<?php

namespace App\Http\Controllers\DeptHead;

use App\Http\Controllers\Controller;

class OfficeUnitWorkPlanController extends Controller
{
    public function index(){
        return view('dept-head.office-unit-work-plan');
    }
}
