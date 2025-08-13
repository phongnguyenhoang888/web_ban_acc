<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Cho phép request này chạy
    }

    public function rules(): array
    {
        return [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
           
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Email này đã tồn tại trong hệ thống.',
            'name.required' => 'Vui lòng nhập tên.',
           
        ];
    }
}
