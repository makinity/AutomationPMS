<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Support\AuditTrailRecorder;
use App\Support\RoleActivationCodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoleAssignmentsController extends Controller
{
    public function __construct(
        protected RoleActivationCodeGenerator $codeGenerator,
        protected AuditTrailRecorder $auditTrailRecorder,
    ) {
    }

    /**
     * Display the role assignments screen.
     */
    public function index(): View
    {
        return view('admin.role-assignments', [
            'employees' => Employee::query()->with('user')->orderBy('full_name')->get(),
            'roles' => UserRole::employeeAssignableCases(),
        ]);
    }

    /**
     * Update the assigned role and activation code for an employee.
     */
    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validate([
            'assigned_role' => ['required', Rule::in(array_map(
                fn (UserRole $role) => $role->value,
                UserRole::employeeAssignableCases(),
            ))],
            'regenerate_code' => ['nullable', 'boolean'],
        ]);

        $assignedRole = UserRole::from($validated['assigned_role']);
        $roleChanged = $employee->assigned_role !== $assignedRole;
        $shouldRegenerate = $request->boolean('regenerate_code');
        $oldValues = [
            'assigned_role' => $employee->assigned_role->value,
            'role_activation_code' => $employee->role_activation_code,
            'runtime_role' => $employee->user?->role?->value,
        ];

        $employee->assigned_role = $assignedRole;

        if ($employee->user) {
            $employee->role_activation_code = null;
            $employee->role_activation_code_generated_at = null;

            $employee->user->forceFill([
                'role' => $assignedRole->value,
            ])->save();
        } elseif ($assignedRole->requiresActivationCode()) {
            if ($roleChanged || $shouldRegenerate || blank($employee->role_activation_code)) {
                $employee->role_activation_code = $this->codeGenerator->generate($assignedRole);
                $employee->role_activation_code_generated_at = now();
            }
        } else {
            $employee->role_activation_code = null;
            $employee->role_activation_code_generated_at = null;
        }

        $employee->save();

        $newValues = [
            'assigned_role' => $employee->assigned_role->value,
            'role_activation_code' => $employee->role_activation_code,
            'runtime_role' => $employee->user?->fresh()?->role?->value,
        ];

        if ($oldValues !== $newValues) {
            $this->auditTrailRecorder->record(
                request: $request,
                module: 'admin.role-assignments',
                event: 'updated',
                auditable: $employee,
                description: sprintf('Updated role assignments for %s.', $employee->full_name),
                oldValues: $oldValues,
                newValues: $newValues,
            );
        }

        return redirect()
            ->route('admin.role-assignments.index')
            ->with('status', sprintf('%s role assignments updated successfully.', $employee->full_name));
    }
}
