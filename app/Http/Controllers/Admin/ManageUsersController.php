<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Office;
use App\Models\User;
use App\Support\AuditTrailRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ManageUsersController extends Controller
{
    public function __construct(
        protected AuditTrailRecorder $auditTrailRecorder,
    ) {
    }

    /**
     * Display the employee and user management screen.
     */
    public function index(): View
    {
        return view('admin.manage-users', [
            'employees' => Employee::query()
                ->with(['office', 'user'])
                ->orderBy('full_name')
                ->get(),
            'offices' => Office::query()->orderBy('name')->get(),
            'standaloneUsers' => User::query()
                ->whereNull('employee_id')
                ->orderBy('name')
                ->get(),
            'employmentStatuses' => ['active', 'inactive', 'on_leave', 'resigned', 'retired'],
        ]);
    }

    /**
     * Update an employee master-data record and linked account status.
     */
    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validate([
            'office_id' => ['nullable', 'exists:offices,id'],
            'position_title' => ['nullable', 'string', 'max:255'],
            'employment_status' => ['required', Rule::in(['active', 'inactive', 'on_leave', 'resigned', 'retired'])],
            'user_is_active' => ['nullable', 'boolean'],
        ]);

        $oldValues = [
            'office_id' => $employee->office_id,
            'position_title' => $employee->position_title,
            'employment_status' => $employee->employment_status,
            'user_is_active' => $employee->user?->is_active,
        ];

        $newValues = [
            'office_id' => $validated['office_id'] ? (int) $validated['office_id'] : null,
            'position_title' => filled($validated['position_title'] ?? null)
                ? trim((string) $validated['position_title'])
                : null,
            'employment_status' => $validated['employment_status'],
            'user_is_active' => $employee->user
                ? $request->boolean('user_is_active')
                : null,
        ];

        if ($oldValues === $newValues) {
            return redirect()
                ->route('admin.manage-users.index')
                ->with('status', sprintf('No changes detected for %s.', $employee->full_name));
        }

        $employee->forceFill([
            'office_id' => $newValues['office_id'],
            'position_title' => $newValues['position_title'],
            'employment_status' => $newValues['employment_status'],
        ])->save();

        if ($employee->user) {
            $employee->user->forceFill([
                'is_active' => (bool) $newValues['user_is_active'],
            ])->save();
        }

        $this->auditTrailRecorder->record(
            request: $request,
            module: 'admin.users',
            event: 'updated',
            auditable: $employee,
            description: sprintf('Updated employee master data for %s.', $employee->full_name),
            oldValues: $oldValues,
            newValues: $newValues,
        );

        return redirect()
            ->route('admin.manage-users.index')
            ->with('status', sprintf('%s updated successfully.', $employee->full_name));
    }
}
