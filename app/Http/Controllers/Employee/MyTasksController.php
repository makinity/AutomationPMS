<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;

class MyTasksController extends Controller
{
    public function index(){
        return view('employee.my-tasks');
    }
}
