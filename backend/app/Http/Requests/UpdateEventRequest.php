<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEventRequest extends FormRequest
{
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
                'min:3'
            ],
            'location' => [
                'sometimes',
                'string',
                'max:255',
                'min:3'
            ],
            'start_time' => [
                'sometimes',
                'date',
                'after:now'
            ],
            'end_time' => [
                'sometimes',
                'date',
                'after:start_time'
            ],
            'max_capacity' => [
                'sometimes',
                'integer',
                'min:1',
                'max:10000'
            ],
            'timezone' => [
                'nullable',
                'string',
                Rule::in(timezone_identifiers_list())
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000'
            ],
            'is_active' => [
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
            'name.min' => 'Event name must be at least 3 characters.',
            'name.max' => 'Event name cannot exceed 255 characters.',

            'location.min' => 'Event location must be at least 3 characters.',
            'location.max' => 'Event location cannot exceed 255 characters.',

            'start_time.date' => 'Event start time must be a valid date.',
            'start_time.after' => 'Event start time must be in the future.',

            'end_time.date' => 'Event end time must be a valid date.',
            'end_time.after' => 'Event end time must be after the start time.',

            'max_capacity.integer' => 'Maximum capacity must be a number.',
            'max_capacity.min' => 'Maximum capacity must be at least 1.',
            'max_capacity.max' => 'Maximum capacity cannot exceed 10,000.',

            'timezone.in' => 'Invalid timezone provided.',

            'description.max' => 'Description cannot exceed 1000 characters.',

            'is_active.boolean' => 'Active status must be true or false.'
        ];
    }

    /**
     * Custom attributes for validator errors
     */
    public function attributes(): array
    {
        return [
            'name' => 'event name',
            'location' => 'event location',
            'start_time' => 'start time',
            'end_time' => 'end time',
            'max_capacity' => 'maximum capacity',
            'timezone' => 'timezone',
            'description' => 'description',
            'is_active' => 'active status'
        ];
    }
}
