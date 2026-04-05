<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;

class ActivateAccountsController extends Controller
{
    public function index(){
        return view('supervisor.activate-accounts');
    }
}
