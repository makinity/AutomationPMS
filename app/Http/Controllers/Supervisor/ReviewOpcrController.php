<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;

class ReviewOpcrController extends Controller
{
    public function index(){
        return view('supervisor.review-opcr');
    }
}
