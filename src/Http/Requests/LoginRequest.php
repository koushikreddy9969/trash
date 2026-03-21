<?php

namespace Src\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Handles validation for user login.
 */
class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for login
     */
    public function rules(): array
    {
        return [
            'phone' => ['required'],
            'password' => ['required'],
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'phone' => preg_replace('/\s+/', '', $this->phone),
        ]);
    }
}