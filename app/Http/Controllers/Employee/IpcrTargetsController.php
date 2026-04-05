<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;

class IpcrTargetsController extends Controller
{
    public function index(){
        return view('employee.ipcr-targets');
    }
}
