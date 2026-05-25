<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KategoriRequest extends FormRequest
{
    /**
     * Hanya admin yang boleh mengakses.
     */
    public function authorize(): bool
    {
        return auth()->check(); // sesuaikan dengan gate/policy jika ada
    }

    /**
     * Aturan validasi.
     */
    public function rules(): array
    {
        return [
            'nama'      => ['required', 'string', 'max:100',
                            Rule::unique('kategori_pengaduans', 'nama')
                                ->ignore($this->route('kategori'))],
            'ikon'      => ['nullable', 'string', 'max:60'],
            'warna'     => ['nullable', Rule::in(['blue','green','red','amber','purple'])],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'status'    => ['required', Rule::in(['aktif','nonaktif'])],
        ];
    }

    /**
     * Pesan validasi kustom (Bahasa Indonesia).
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique'   => 'Nama kategori sudah digunakan.',
            'nama.max'      => 'Nama kategori maksimal 100 karakter.',
            'status.in'     => 'Status harus berupa aktif atau nonaktif.',
        ];
    }
}