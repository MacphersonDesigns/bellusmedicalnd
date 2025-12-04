<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UpdateProfileRequest extends FormRequest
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
    public function rules()
    {
        $user = Auth::user();

        return [
            'first_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,

            'current_password' => [
                'nullable',
                'required_with:new_password',
                'current_password',
            ],

            'new_password' => [
                'nullable',
                'string',
                'confirmed',
                Password::min(8),
            ],
        ];
    }

    public function messages()
    {
        return [
            'first_name.required' => 'First name is required',
            'new_password.confirmed' => 'Password confirmation does not match',
            'current_password.current_password' => 'The current password is incorrect.',
        ];
    }
}
