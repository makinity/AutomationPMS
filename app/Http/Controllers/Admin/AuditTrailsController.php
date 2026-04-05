<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class AuditTrailsController extends Controller
{
    public function index(){
        return view('admin.audit-trails');
    }
}
