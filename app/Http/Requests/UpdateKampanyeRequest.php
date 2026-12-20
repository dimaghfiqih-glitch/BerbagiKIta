<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKampanyeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'kategori_kampanye_id' => ['required', 'exists:kategori_kampanye,id'],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
            'target_dana' => ['required', 'integer', 'min:1000'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_akhir' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'kategori_kampanye_id.required' => 'Kategori kampanye wajib dipilih.',
            'kategori_kampanye_id.exists' => 'Kategori kampanye tidak ditemukan.',
            'judul.required' => 'Judul kampanye wajib diisi.',
            'judul.max' => 'Judul maksimal 150 karakter.',
            'deskripsi.required' => 'Deskripsi kampanye wajib diisi.',
            'target_dana.required' => 'Target dana wajib diisi.',
            'target_dana.integer' => 'Target dana harus berupa angka bulat.',
            'target_dana.min' => 'Target dana minimal Rp1.000.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_akhir.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal mulai.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat JPG, JPEG, atau PNG.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
