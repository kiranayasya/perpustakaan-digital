<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BukuRequest extends FormRequest
{
    // Berhenti di aturan pertama yang gagal, jadi satu pesan per kolom
    protected $stopOnFirstFailure = true;

    public function authorize(): bool
    {
        return true; // akses sudah dijaga middleware auth dan role
    }

    // Bersihkan input sebelum divalidasi
    protected function prepareForValidation(): void
    {
        $this->merge([
            'kode_buku' => strtoupper(trim((string) $this->kode_buku)),
            'judul'     => trim(strip_tags((string) $this->judul)),
            'penulis'   => trim(strip_tags((string) $this->penulis)),
        ]);
    }

    public function rules(): array
    {
        $buku = $this->route('buku'); // null saat tambah, model Buku saat edit

        return [
            'kode_buku' => [
                'required', 'string', 'max:20',
                'regex:/^BK-\d{3,}$/',
                Rule::unique('bukus', 'kode_buku')->ignore($buku?->id),
            ],
            'judul'        => ['required', 'string', 'min:3', 'max:255'],
            'penulis'      => ['required', 'string', 'min:3', 'max:255', 'regex:/^[\pL\s.\'\-,]+$/u'],
            'tahun_terbit' => ['required', 'integer', 'between:1000,' . date('Y')],
            'stok'         => ['required', 'integer', 'between:0,9999'],
            'cover'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=100,min_height=100'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_buku.required' => 'Kode buku wajib diisi.',
            'kode_buku.max'      => 'Kode buku maksimal 20 karakter.',
            'kode_buku.regex'    => 'Format kode buku harus BK- diikuti angka, contoh: BK-009.',
            'kode_buku.unique'   => 'Kode buku ini sudah terdaftar. Gunakan kode lain.',

            'judul.required' => 'Judul wajib diisi.',
            'judul.min'      => 'Judul minimal 3 karakter.',
            'judul.max'      => 'Judul maksimal 255 karakter.',

            'penulis.required' => 'Penulis wajib diisi.',
            'penulis.min'      => 'Nama penulis minimal 3 karakter.',
            'penulis.max'      => 'Nama penulis maksimal 255 karakter.',
            'penulis.regex'    => 'Nama penulis hanya boleh berisi huruf, spasi, titik, koma, apostrof, dan tanda hubung.',

            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'tahun_terbit.integer'  => 'Tahun terbit harus berupa angka.',
            'tahun_terbit.between'  => 'Tahun terbit harus antara 1000 sampai ' . date('Y') . '.',

            'stok.required' => 'Stok wajib diisi.',
            'stok.integer'  => 'Stok harus berupa bilangan bulat.',
            'stok.between'  => 'Stok harus antara 0 sampai 9999.',

            'cover.image'      => 'File cover harus berupa gambar.',
            'cover.mimes'      => 'Format cover harus JPG, PNG, atau WEBP.',
            'cover.max'        => 'Ukuran cover maksimal 2MB.',
            'cover.dimensions' => 'Ukuran gambar terlalu kecil, minimal 100 x 100 piksel.',
            'cover.uploaded'   => 'Cover gagal diunggah. Coba file yang lebih kecil.',
        ];
    }
}