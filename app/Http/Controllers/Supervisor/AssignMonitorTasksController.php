<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;

class AssignMonitorTasksController extends Controller
{
    public function index(){
        return view('supervisor.assign-monitor-tasks');
    }
}
