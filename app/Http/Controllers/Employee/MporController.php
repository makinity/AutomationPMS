<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;

class MporController extends Controller
{
    public function index(){
        return view('employee.mpor');
    }
}
