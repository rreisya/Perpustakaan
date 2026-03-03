<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AuthorRequest extends FormRequest
{
    public function rules(): array
{
    return array(
        'author_name' => 'required|string|max:150',
        'author_description' => 'string|max:150'
    );
}

public function messages(): array
{
    return array(
        'author_name.required' => 'Name field is required',
        'author_name.max' => 'Maximum character for Name field is 150',
        'author_name.string' => 'Description field must be a string',
        'author_description.string' => 'Description field must be a string',
        'author_description.max' => 'Maximum character for Name field is 150',
    );
}
}
