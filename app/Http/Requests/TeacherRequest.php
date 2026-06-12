<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TeacherRequest extends FormRequest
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
            'phone' => ['required','regex:/^\+?[0-9]{9,15}$/',],
            'address' => ['required', 'max:255'],
            'email' => ['required','email:rfc,dns', 'unique:teachers,email,' . $this->route('id')],
        ];
    }
};

