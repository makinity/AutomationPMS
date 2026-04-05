<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Office;
use App\Support\AuditTrailRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ManageOfficesController extends Controller
{
    public function __construct(
        protected AuditTrailRecorder $auditTrailRecorder,
    ) {
    }

    /**
     * Display the office management screen.
     */
    public function index(): View
    {
        return view('admin.manage-offices', [
            'offices' => Office::query()->withCount('employees')->orderBy('name')->get(),
        ]);
    }

    /**
     * Persist a newly created office.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('offices', 'code')],
            'name' => ['required', 'string', 'max:255', Rule::unique('offices', 'name')],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $office = Office::create([
            'code' => Str::upper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->auditTrailRecorder->record(
            request: $request,
            module: 'admin.offices',
            event: 'created',
            auditable: $office,
            description: sprintf('Created office %s.', $office->name),
            newValues: $office->only(['code', 'name', 'is_active']),
        );

        return redirect()
            ->route('admin.manage-offices.index')
            ->with('status', sprintf('%s created successfully.', $office->name));
    }

    /**
     * Update an existing office.
     */
    public function update(Request $request, Office $office): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('offices', 'code')->ignore($office->id)],
            'name' => ['required', 'string', 'max:255', Rule::unique('offices', 'name')->ignore($office->id)],
            'is_active' => ['required', 'boolean'],
        ]);

        $oldValues = $office->only(['code', 'name', 'is_active']);
        $newValues = [
            'code' => Str::upper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'is_active' => (bool) $validated['is_active'],
        ];

        if ($oldValues === $newValues) {
            return redirect()
                ->route('admin.manage-offices.index')
                ->with('status', sprintf('No changes detected for %s.', $office->name));
        }

        $office->update($newValues);

        $this->auditTrailRecorder->record(
            request: $request,
            module: 'admin.offices',
            event: 'updated',
            auditable: $office,
            description: sprintf('Updated office %s.', $office->name),
            oldValues: $oldValues,
            newValues: $newValues,
        );

        return redirect()
            ->route('admin.manage-offices.index')
            ->with('status', sprintf('%s updated successfully.', $office->name));
    }
}
