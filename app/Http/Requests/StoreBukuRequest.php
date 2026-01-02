<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBukuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // harus true agar request diizinkan
    }

    public function rules(): array
    {
        return [
            'judul_buku'   => 'required|string|max:255',
            'tahun_terbit' => 'required|digits:4|integer|min:1900|max:2099',
            'pengarang'    => 'required|string|max:255',
            'harga'        => 'required|integer|min:0',
        ];
    }
}
