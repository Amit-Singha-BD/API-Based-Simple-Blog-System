<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateUserRequest extends FormRequest {

    public function authorize(): bool {
        return true;
    }

    public function rules(): array {
        return [
            'name'     => 'required|string|min:3|max:100',
            'role'     => 'required|in:super_admin,admin,editor',
            'image'    => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'phone'    => ['required', 'regex:/^\d{11}$/'],
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|max:50|confirmed',
        ];
    }

    public function messages(): array {
        return [
            'name.required'     => 'Full name is required.',
            'name.string'       => 'Full name must be a valid text.',
            'name.min'          => 'Full name must be at least 3 characters.',
            'name.max'          => 'Full name may not exceed 100 characters.',

            'role.required'     => 'Role selection is required.',
            'role.in'           => 'Selected role is invalid.',

            'image.image'       => 'Uploaded file must be an image.',
            'image.mimes'       => 'Image must be a file of type: jpeg, png, jpg, gif.',
            'image.max'         => 'Image size may not exceed 2MB.',

            'phone.required'    => 'Phone number is required.',
            'phone.regex'       => 'Phone number must be exactly 11 digits and numeric only.',

            'email.required'    => 'Email address is required.',
            'email.email'       => 'Please enter a valid email address.',
            'email.unique'      => 'This email is already registered.',

            'password.required' => 'Password is required.',
            'password.string'   => 'Password must be a valid text.',
            'password.min'      => 'Password must be at least 8 characters.',
            'password.max'      => 'Password may not exceed 50 characters.',
            'password.confirmed'=> 'Password confirmation does not match.',
        ];
    }
}
