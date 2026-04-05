<?php

namespace App\Support;

use App\Models\AuditTrail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AuditTrailRecorder
{
    /**
     * Persist an audit-trail entry for an authenticated action.
     *
     * @param  array<string, mixed>  $oldValues
     * @param  array<string, mixed>  $newValues
     */
    public function record(
        Request $request,
        string $module,
        string $event,
        ?Model $auditable = null,
        ?string $description = null,
        array $oldValues = [],
        array $newValues = [],
    ): AuditTrail {
        return AuditTrail::create([
            'actor_user_id' => $request->user()?->id,
            'module' => $module,
            'event' => $event,
            'auditable_type' => $auditable?->getMorphClass(),
            'auditable_id' => $auditable?->getKey(),
            'description' => $description,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'old_values' => $oldValues === [] ? null : $oldValues,
            'new_values' => $newValues === [] ? null : $newValues,
            'occurred_at' => now(),
        ]);
    }
}
