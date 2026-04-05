<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index(){
        $role = auth()->user()?->role?->value;

        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'supervisor' => redirect()->route('supervisor.dashboard'),
            'dept_head' => redirect()->route('dept-head.dashboard'),
            'pmt' => redirect()->route('pmt.dashboard'),
            'employee' => redirect()->route('employee.dashboard'),
            default => abort(404),
        };
    }
}
