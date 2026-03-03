<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // set ke true agar request ini boleh dipakai
    }

    public function rules(): array
{
    return [
        'firstname' => 'required|max:150',
        'lastname' => 'required|max:150',
        'username' => 'required|max:150',
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
        'password' => 'required'
    ];
}
}
