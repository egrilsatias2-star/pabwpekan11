<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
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
            'judul' => ['sometimes', 'required', 'string', 'max:200'],
            'penulis' => ['sometimes', 'required', 'string', 'max:200'],
            'penerbit' => ['sometimes', 'required', 'string', 'max:200'],
            'tahun_terbit' => ['sometimes', 'required', 'integer', 'digits:4', 'min:1000', 'max:2100'],
            'stok' => ['sometimes', 'required', 'integer', 'min:0'],
            'cover' => ['nullable', 'file', 'max:2048', 'mimes:jpg,jpeg,png'],
            'remove_cover' => ['sometimes', 'boolean'],
        ];
    }
}
