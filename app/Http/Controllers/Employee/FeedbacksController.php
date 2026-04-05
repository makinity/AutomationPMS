<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;

class FeedbacksController extends Controller
{
    public function index(){
        return view('employee.feedbacks');
    }
}
