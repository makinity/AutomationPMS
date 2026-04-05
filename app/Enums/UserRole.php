<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Supervisor = 'supervisor';
    case DeptHead = 'dept_head';
    case Pmt = 'pmt';
    case Employee = 'employee';

    /**
     * Get all scalar enum values.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get the employee-assignable roles.
     *
     * @return list<self>
     */
    public static function employeeAssignableCases(): array
    {
        return array_values(array_filter(
            self::cases(),
            fn (self $role) => $role !== self::Admin,
        ));
    }

    /**
     * Get a display label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Supervisor => 'Supervisor',
            self::DeptHead => 'Department Head',
            self::Pmt => 'PMT',
            self::Employee => 'Employee',
        };
    }

    /**
     * Get the sidebar section title for the role.
     */
    public function sidebarTitle(): string
    {
        return match ($this) {
            self::Admin => 'Admin Panel',
            self::Supervisor => 'Supervisor Panel',
            self::DeptHead => 'Department Head Panel',
            self::Pmt => 'PMT Panel',
            self::Employee => 'Employee Panel',
        };
    }

    /**
     * Determine whether the role needs an activation code.
     */
    public function requiresActivationCode(): bool
    {
        return match ($this) {
            self::Supervisor, self::DeptHead, self::Pmt => true,
            self::Admin, self::Employee => false,
        };
    }

    /**
     * Get the activation-code prefix for the role.
     */
    public function activationCodePrefix(): ?string
    {
        return match ($this) {
            self::Supervisor => 'SPVR',
            self::DeptHead => 'DHEAD',
            self::Pmt => 'PMT',
            self::Admin, self::Employee => null,
        };
    }

    /**
     * Get the dashboard summary line for the role.
     */
    public function dashboardSummary(): string
    {
        return match ($this) {
            self::Admin => 'You can manage role assignments, assign roles, and control activation codes from this account.',
            self::Supervisor => 'You can manage unit planning, oversee tasks, and review accomplishment outputs.',
            self::DeptHead => 'You can consolidate office plans, review OPCRs, and prepare submissions for PMT.',
            self::Pmt => 'You can approve plans, validate accomplishments, and calibrate ratings.',
            self::Employee => 'You can manage targets, task logs, and view performance outputs from this account.',
        };
    }
}
