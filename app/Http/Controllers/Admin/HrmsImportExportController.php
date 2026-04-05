<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class HrmsImportExportController extends Controller
{
    public function index(){
        return view('admin.hrms-import-export');
    }
}
