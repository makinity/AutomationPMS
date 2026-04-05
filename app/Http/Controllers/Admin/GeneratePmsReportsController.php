<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class GeneratePmsReportsController extends Controller
{
    public function index(){
        return view('admin.generate-pms-reports');
    }
}
