<?php

namespace App\Support;

use App\Enums\UserRole;
use App\Models\Employee;
use InvalidArgumentException;

class RoleActivationCodeGenerator
{
    /**
     * Generate the next available activation code for a managerial role.
     */
    public function generate(UserRole $role): string
    {
        if (! $role->requiresActivationCode()) {
            throw new InvalidArgumentException('The selected role does not use activation codes.');
        }

        $prefix = $role->activationCodePrefix();
        $year = now()->year;
        $pattern = sprintf('%s-%d-', $prefix, $year);

        $maxSequence = Employee::query()
            ->where('role_activation_code', 'like', $pattern.'%')
            ->pluck('role_activation_code')
            ->map(function (string $code): int {
                $segments = explode('-', $code);

                return (int) end($segments);
            })
            ->max() ?? 0;

        do {
            $maxSequence++;
            $candidate = sprintf('%s%03d', $pattern, $maxSequence);
        } while (Employee::query()->where('role_activation_code', $candidate)->exists());

        return $candidate;
    }
}
