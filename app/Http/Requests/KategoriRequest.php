<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KategoriRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $kategoriId = $this->route('kategori')?->id;

        return [
            'nama'      => 'required|string|max:100',
            'kode'      => [
                'required',
                'string',
                'max:10',
                'uppercase',
                Rule::unique('kategoris', 'kode')->ignore($kategoriId),
            ],
            'deskripsi' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required'  => 'Nama kategori wajib diisi.',
            'kode.required'  => 'Kode kategori wajib diisi.',
            'kode.unique'    => 'Kode kategori sudah digunakan.',
            'kode.uppercase' => 'Kode kategori harus huruf besar.',
            'kode.max'       => 'Kode kategori maksimal 10 karakter.',
        ];
    }
}
