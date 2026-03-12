<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|max:255',
            'body' => 'required',
            'email' => 'required|email'
        ];
    }

    // Optional custom messages
    public function messages()
    {
        return [
            'title.required' => 'Title is required',
            'body.required' => 'Body cannot be empty',
            'email.required' => 'Email is required'
        ];
    }

}