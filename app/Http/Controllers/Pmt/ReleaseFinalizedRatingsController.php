<?php

namespace App\Http\Controllers\Pmt;

use App\Http\Controllers\Controller;

class ReleaseFinalizedRatingsController extends Controller
{
    public function index(){
        return view('pmt.release-finalized-ratings');
    }
}
