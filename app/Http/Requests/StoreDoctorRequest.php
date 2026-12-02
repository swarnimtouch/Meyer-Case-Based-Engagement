<?php

namespace App\Http\Requests;

use App\Models\Doctor;
use App\Support\IndiaLocations;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StoreDoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $mobile = preg_replace('/\D/', '', (string) $this->input('mobile_number'));

        if (strlen($mobile) === 12 && str_starts_with($mobile, '91')) {
            $mobile = substr($mobile, 2);
        }

        $this->merge([
            'name' => trim((string) $this->input('name')),
            'degree' => trim((string) $this->input('degree')),
            'mobile_number' => $mobile,
            'email' => strtolower(trim((string) $this->input('email'))),
            'city' => trim((string) $this->input('city')),
            'state' => trim((string) $this->input('state')),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100', 'regex:/^[\pL\s.\'-]+$/u'],
            'degree' => ['required', 'string', 'min:2', 'max:100'],
            'mobile_number' => ['required', 'regex:/^[6-9]\d{9}$/'],
            'email' => ['required', 'email:rfc', 'max:255', 'unique:doctors,email'],
            'city' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s.\'-]+$/u'],
            'state' => ['required', Rule::in(IndiaLocations::states())],
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex' => 'Doctor name may only contain letters, spaces, apostrophes, dots, and hyphens.',
            'mobile_number.regex' => 'Please enter a valid 10-digit Indian mobile number.',
            'email.unique' => 'A doctor with this email address is already registered.',
            'city.regex' => 'City name may only contain letters, spaces, apostrophes, dots, and hyphens.',
            'state.in' => 'Please select a valid state.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        $email = strtolower(trim((string) $this->input('email')));

        if ($validator->errors()->has('email')
            && Doctor::whereRaw('LOWER(email) = ?', [$email])->exists()) {
            throw new ValidationException(
                $validator,
                redirect()->route('doctor.login')
                    ->withInput(['email' => $email])
                    ->with('login_message', 'This email ID is already registered. Please log in to continue.')
            );
        }

        parent::failedValidation($validator);
    }
}
