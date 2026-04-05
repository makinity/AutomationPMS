<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;

class FinalRatingsFeedbackController extends Controller
{
    public function index(){
        return view('supervisor.final-ratings-feedback');
    }
}
