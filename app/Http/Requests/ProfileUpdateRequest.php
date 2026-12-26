<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Services\AccountSecurityEventService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\Validator;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $user = $this->user();
        $emailIsChanging = $user
            && strtolower(trim((string) $this->input('email', ''))) !== strtolower((string) $user->email);

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user?->id),
            ],
            'current_password' => $emailIsChanging
                ? ['required', 'current_password']
                : ['nullable'],
        ];
    }

    /** Log failed reauthentication attempts without recording the password. */
    protected function failedValidation(Validator $validator): void
    {
        $user = $this->user();
        $submittedEmail = strtolower(trim((string) $this->input('email', '')));

        if ($user && $submittedEmail !== '' && $submittedEmail !== strtolower((string) $user->email)) {
            $events = app(AccountSecurityEventService::class);

            if ($validator->errors()->has('current_password')) {
                $events->record(
                    $this,
                    'email_change_password_failed',
                    'warning',
                    $user,
                    $submittedEmail,
                    (string) $user->email,
                    ['reason' => 'current_password_missing_or_incorrect']
                );
            } elseif ($validator->errors()->has('email')) {
                $events->record(
                    $this,
                    'email_change_validation_rejected',
                    'warning',
                    $user,
                    $submittedEmail,
                    (string) $user->email,
                    ['reason' => 'email_validation_failed']
                );
            }
        }

        parent::failedValidation($validator);
    }
}
