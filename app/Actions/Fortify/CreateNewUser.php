<?php

namespace App\Actions\Fortify;

use App\Enums\UserRole;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Throwable;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, mixed>  $input
     *
     * @throws ValidationException
     */
    public function create(array $input): User
    {
        $employee = null;

        Validator::make($input, [
            'activation_id' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
            'password' => $this->passwordRules(),
        ])->after(function ($validator) use ($input, &$employee): void {
            $activationId = $this->normalize($input['activation_id'] ?? null);
            $email = $this->normalize($input['email'] ?? null);

            $employee = Employee::query()
                ->with('user')
                ->where(function ($query) use ($activationId): void {
                    $query->whereRaw('lower(employee_number) = ?', [$activationId])
                        ->orWhereRaw('lower(role_activation_code) = ?', [$activationId]);
                })
                ->first();

            if (! $employee) {
                $validator->errors()->add('activation_id', 'The provided activation ID was not found in the synced HRMS data.');

                return;
            }

            if ($employee->assigned_role === UserRole::Admin) {
                $validator->errors()->add('activation_id', 'Admin accounts are created manually and cannot be activated from the public form.');

                return;
            }

            $expectedActivationId = $employee->assigned_role->requiresActivationCode()
                ? $employee->role_activation_code
                : $employee->employee_number;

            if ($this->normalize($expectedActivationId) !== $activationId) {
                $validator->errors()->add('activation_id', 'The provided activation ID does not match the assigned access record for this employee.');
            }

            if ($this->normalize($employee->official_email) !== $email) {
                $validator->errors()->add('email', 'The provided Gmail does not match the synced HRMS record for this employee.');
            }

            if ($employee->user) {
                $validator->errors()->add('activation_id', 'This employee already has an activated PMS account.');
            }

            $emailAlreadyExists = User::query()
                ->whereRaw('lower(email) = ?', [$this->normalize($employee->official_email)])
                ->exists();

            if ($emailAlreadyExists) {
                $validator->errors()->add('email', 'An activated PMS account already exists for this Gmail address.');
            }
        })->validate();

        if (! $employee instanceof Employee) {
            throw ValidationException::withMessages([
                'activation_id' => 'The provided activation ID could not be validated.',
            ]);
        }

        $profilePhotoPath = $this->storeProfilePhoto($input['profile_photo'] ?? null);

        try {
            return DB::transaction(function () use ($employee, $profilePhotoPath, $input): User {
                $user = User::create([
                    'employee_id' => $employee->id,
                    'name' => $employee->full_name,
                    'email' => $employee->official_email,
                    'role' => $employee->assigned_role,
                    'is_active' => true,
                    'activated_at' => now(),
                    'email_verified_at' => now(),
                    'password' => Hash::make($input['password']),
                    'profile_photo_path' => $profilePhotoPath,
                ]);

                if ($employee->assigned_role->requiresActivationCode()) {
                    $employee->forceFill([
                        'role_activation_code' => null,
                        'role_activation_code_generated_at' => null,
                    ])->save();
                }

                return $user;
            });
        } catch (Throwable $throwable) {
            if ($profilePhotoPath) {
                Storage::disk('public')->delete($profilePhotoPath);
            }

            throw $throwable;
        }
    }

    /**
     * Normalize user-supplied identifiers for case-insensitive matching.
     */
    protected function normalize(mixed $value): string
    {
        return Str::lower(trim((string) $value));
    }

    /**
     * Persist the uploaded profile photo if one was provided.
     */
    protected function storeProfilePhoto(mixed $photo): ?string
    {
        if (! $photo instanceof UploadedFile) {
            return null;
        }

        return $photo->store('profile-photos', 'public');
    }
}
