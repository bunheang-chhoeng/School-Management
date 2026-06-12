<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'max:255'],
            'gender' => ['required', 'in:Male,Female'],
            'dob' => ['required', 'date', 'before:today'],
            'phone' => ['required', 'regex:/^(\+855|0)[0-9]{8,9}$/'],
            'address' => ['required', 'max:255'],
            'class_ids' => ['required', 'array', 'min:1'],
            'class_ids.*' => ['exists:classes,id'],
        ];
    }
}
