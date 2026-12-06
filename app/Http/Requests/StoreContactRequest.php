<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:120',
            ],
            'phone' => [
                'required',
                'string',
                'regex:/^(?=.*[0-9])[+0-9()\s-]{7,30}$/',
            ],
            'service' => [
                'required',
                'string',
                Rule::in(config('klyvanta.contact_services')),
            ],
            'message' => [
                'required',
                'string',
                'max:3000',
            ],
            'website' => [
                'nullable',
                'size:0',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your name.',
            'name.max' => 'Your name must be 120 characters or fewer.',
            'phone.required' => 'Please enter your phone number.',
            'phone.regex' => 'Enter a phone number with 7 to 30 characters, including at least one digit. Use digits, spaces, +, parentheses or hyphens.',
            'service.required' => 'Please select a service.',
            'service.in' => 'Please select one of the listed services.',
            'message.required' => 'Please tell us about your requirement.',
            'message.max' => 'Your message must be 3,000 characters or fewer.',
            'website.size' => 'Invalid submission.',
        ];
    }
}
