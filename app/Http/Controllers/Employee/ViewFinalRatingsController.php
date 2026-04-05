<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;

class ViewFinalRatingsController extends Controller
{
    public function index(){
        return view('employee.view-final-ratings');
    }
}
