<?php

namespace App\Http\Controllers\DeptHead;

use App\Http\Controllers\Controller;

class ReviewOpcrController extends Controller
{
    public function index(){
        return view('dept-head.review-opcr');
    }
}
