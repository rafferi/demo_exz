<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'login' => 'required|string|min:6|unique:users|regex:/^[a-zA-Z0-9]+$/',
            'password' => 'required|string|min:8',
            'full_name' => 'required|string|regex:/^[а-яА-ЯёЁ\s]+$/u',
            'phone' => 'required|string|regex:/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/',
            'email' => 'required|email|unique:users',
        ];
    }


}
