<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends FormRequest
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
            "name"=> "required|string|max:255",
            "email"=> "required|string|email|max:255|unique:students",
            "contact"=> "nullable|string|max:20",
        ];
    }

    public function messages()
    {
        return [
            "name.required" => "Name is required",
            "email.required"=> "Email is required",
            "email.email"=> "Email must be a valid email address",
            "email.unique"=> "Email is already taken",
        ];

    }
}
