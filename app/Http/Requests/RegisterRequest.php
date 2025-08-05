<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:50'],
            'middle_name' => ['nullable', 'string', 'max:50'],
            'surname' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email:rfc,dns', 'max:255', 'unique:users,email'],
            'mobile' => ['required', 'string', 'max:20', 'regex:/^\+?\d{10,15}$/'],
            'username' => ['required', 'string', 'between:3,30', 'alpha_dash', 'unique:users,username'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',     // password_confirmation must match
                'regex:/[A-Z]/', // at least one uppercase
                'regex:/[a-z]/', // at least one lowercase
                'regex:/[0-9]/', // at least one number
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'mobile.regex' => 'Mobile must be digits with optional + and 10–15 in length.',
            'password.regex' => 'Password must include upper, lower, and numeric characters.',
        ];
    }
}
