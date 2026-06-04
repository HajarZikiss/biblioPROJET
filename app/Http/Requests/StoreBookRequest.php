<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'designation' => 'required|string|max:50|unique:books,designation',
            'auteur' => 'required|string|max:50',
            'prix' => 'required|numeric|min:0',
            'type' => 'required|string|max:100',
            'description' => 'nullable|string',
            'cover' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }
}
