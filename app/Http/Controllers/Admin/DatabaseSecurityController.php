<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DatabaseSecurityController extends Controller
{
    public function index(){
        return view('admin.database-security');
    }
}
