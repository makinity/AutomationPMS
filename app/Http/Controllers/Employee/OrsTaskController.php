<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;

class OrsTaskController extends Controller
{
    public function index(){
        return view('employee.ors-task');
    }
}
