<?php

namespace App\Http\Controllers\Pmt;

use App\Http\Controllers\Controller;

class TopPerformersPraiseController extends Controller
{
    public function index(){
        return view('pmt.top-performers-praise');
    }
}
