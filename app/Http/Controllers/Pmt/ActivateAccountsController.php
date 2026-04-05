<?php

namespace App\Http\Controllers\Pmt;

use App\Http\Controllers\Controller;

class ActivateAccountsController extends Controller
{
    public function index(){
        return view('pmt.activate-accounts');
    }
}
