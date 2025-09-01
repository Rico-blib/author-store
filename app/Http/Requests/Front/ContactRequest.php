<?php

// app/Http/Requests/Front/ContactRequest.php
namespace App\Http\Requests\Front;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'      => 'required|string|min:2|max:100',
            'email'     => 'required|email:rfc,dns|max:160',
            'subject'   => 'nullable|string|max:150',
            'message'   => 'required|string|min:10|max:2000',
            // simple honeypot (must remain empty)
            'nickname'  => 'nullable|size:0',
        ];
    }

    public function messages(): array
    {
        return [
            'nickname.size' => 'Spam detected.',
        ];
    }
}
