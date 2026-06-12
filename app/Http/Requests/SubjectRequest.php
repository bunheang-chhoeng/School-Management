<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SubjectRequest extends FormRequest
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
            'name'        => ['required', 'string', 'max:255'],
            'code'        => ['required', 'string', 'max:20', 'unique:subjects,code,' . $this->route('id'), 'regex:/^[A-Z0-9\-]+$/',],
            'description' => ['nullable', 'string', 'max:1000'],
            // Optional relationship sync — arrays of IDs
            'class_ids'   => ['nullable', 'array'],
            'class_ids.*' => ['integer', 'exists:classes,id'],
            'teacher_ids'   => ['nullable', 'array'],
            'teacher_ids.*' => ['integer', 'exists:teachers,id'],
        ];
    }
}
