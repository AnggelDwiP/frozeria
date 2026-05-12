<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BarangRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'nama'          => 'required|string|max:200',
            'kategori_id'   => 'nullable|exists:kategoris,id',
            'jumlah_stok'   => 'required|integer|min:0',
            'stok_minimum'  => 'nullable|integer|min:0',
            'satuan'        => 'required|string|max:50',
            'harga_jual'    => 'required|integer|min:0',
            'harga_beli'    => 'nullable|integer|min:0',
            'berat_ukuran'  => 'nullable|string|max:100',
            'lokasi_simpan' => 'nullable|string|max:100',
            'deskripsi'     => 'nullable|string',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required'        => 'Nama barang wajib diisi.',
            'jumlah_stok.required' => 'Jumlah stok wajib diisi.',
            'satuan.required'      => 'Satuan wajib diisi.',
            'harga_jual.required'  => 'Harga jual wajib diisi.',
            'foto.image'           => 'File harus berupa gambar.',
            'foto.max'             => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
