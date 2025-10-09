<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAttendeeRequest extends FormRequest
{
    /**
     *  Making it true as of now no authentication is required
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for the request
     */
    public function rules(): array
    {
        return [
            'name' => [
                'sometimes',
                'string',
                'max:255',
                'min:2'
            ],
            'email' => [
                'sometimes',
                'email',
                'max:255'
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[\+]?[1-9][\d]{0,15}$/'
            ],
            'notes' => [
                'nullable',
                'string',
                'max:500'
            ],
            'is_confirmed' => [
                'sometimes',
                'boolean'
            ]
        ];
    }

    /**
     * Custom messages for validator errors
     */
    public function messages(): array
    {
        return [
            'name.min' => 'Name must be at least 2 characters.',
            'name.max' => 'Name cannot exceed 255 characters.',
            
            'email.email' => 'Please provide a valid email address.',
            'email.max' => 'Email address cannot exceed 255 characters.',
            
            'phone.regex' => 'Please provide a valid phone number.',
            'phone.max' => 'Phone number cannot exceed 20 characters.',
            
            'notes.max' => 'Notes cannot exceed 500 characters.',
            
            'is_confirmed.boolean' => 'Confirmation status must be true or false.'
        ];
    }

    /**
     * Custom attributes for validator errors
     */
    public function attributes(): array
    {
        return [
            'name' => 'name',
            'email' => 'email address',
            'phone' => 'phone number',
            'notes' => 'notes',
            'is_confirmed' => 'confirmation status'
        ];
    }
}
