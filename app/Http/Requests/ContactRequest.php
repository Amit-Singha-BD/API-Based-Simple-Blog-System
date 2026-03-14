<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest {

    public function authorize(): bool{
        return true;
    }

    public function rules(): array{
        return [
            'user_name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|min:10|max:2000',
        ];
    }

    public function messages(): array{
        return [
            'user_name.required'    => 'Please enter your full name.',
            'user_name.max'         => 'Your name may not exceed 100 characters.',

            'email.required'   => 'Email address is required.',
            'email.email'      => 'Please provide a valid email address.',
            'email.max'        => 'Email address may not exceed 150 characters.',

            'subject.required' => 'Subject is required.',
            'subject.max'      => 'Subject may not exceed 200 characters.',

            'message.required' => 'Please write your message.',
            'message.min'      => 'Your message must be at least 10 characters long.',
            'message.max'      => 'Your message may not exceed 2000 characters.',
        ];
    }
}
