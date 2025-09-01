<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Admin middleware controls access
    }

    public function rules(): array
    {
        return [
            'name'       => 'required|string|max:255',
            'role'       => 'nullable|string|max:255',
            'message'    => 'required|string|max:2000',
            'photo'      => 'nullable|image|max:2048',
            'is_visible' => 'nullable|boolean',
            'position'   => 'nullable|integer',
        ];
    }
}
