<?php

namespace App\Http\Controllers\DeptHead;

use App\Http\Controllers\Controller;

class DevelopmentInterventionsController extends Controller
{
    public function index(){
        return view('dept-head.development-interventions');
    }
}
