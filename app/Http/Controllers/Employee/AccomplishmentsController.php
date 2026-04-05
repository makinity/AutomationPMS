<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;

class AccomplishmentsController extends Controller
{
    public function index(){
        return view('employee.accomplishments');
    }
}
