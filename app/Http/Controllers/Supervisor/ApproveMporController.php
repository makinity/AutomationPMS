<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;

class ApproveMporController extends Controller
{
    public function index(){
        return view('supervisor.approve-mpor');
    }
}
