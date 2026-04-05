<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;

class EndorseSmporIpcrController extends Controller
{
    public function index(){
        return view('supervisor.endorse-smpor-ipcr');
    }
}
