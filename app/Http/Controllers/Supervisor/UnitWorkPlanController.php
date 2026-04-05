<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;

class UnitWorkPlanController extends Controller
{
    public function index(){
        return view('supervisor.unit-work-plan');
    }
}
