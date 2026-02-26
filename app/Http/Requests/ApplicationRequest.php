<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_id'      => 'required|exists:courses,id',
            'desired_date'   => 'required',
            'payment_method' => 'required|in:cash,phone_transfer',
        ];
    }
}
