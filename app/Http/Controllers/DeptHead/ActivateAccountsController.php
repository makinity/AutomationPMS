<?php

namespace App\Http\Controllers\DeptHead;

use App\Http\Controllers\Controller;

class ActivateAccountsController extends Controller
{
    public function index(){
        return view('dept-head.activate-accounts');
    }
}
