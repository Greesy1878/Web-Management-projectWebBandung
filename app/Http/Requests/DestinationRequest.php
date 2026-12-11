<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DestinationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validate all required destination/UMKM fields matching the NOT NULL database schema.
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:100',
            'lokasi' => 'required|string|max:255',
            'service' => 'required|string',
            'map' => 'required|string',
            'content' => 'required|string',
            'image' => 'required|url|max:500',
            'imageberita' => 'required|url|max:500',
            'imagedestination' => 'required|url|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul wajib diisi.',
            'title.max' => 'Judul maksimal 100 karakter.',
            'lokasi.required' => 'Lokasi wajib diisi.',
            'lokasi.max' => 'Lokasi maksimal 255 karakter.',
            'service.required' => 'Layanan (Service) wajib diisi.',
            'map.required' => 'Koordinat Google Maps wajib diisi.',
            'content.required' => 'Konten wajib diisi.',
            'image.required' => 'URL Gambar Utama wajib diisi.',
            'image.url' => 'URL Gambar Utama harus berupa URL yang valid (contoh: https://...).',
            'image.max' => 'URL Gambar Utama maksimal 500 karakter.',
            'imageberita.required' => 'URL Gambar Berita wajib diisi.',
            'imageberita.url' => 'URL Gambar Berita harus berupa URL yang valid (contoh: https://...).',
            'imageberita.max' => 'URL Gambar Berita maksimal 500 karakter.',
            'imagedestination.required' => 'URL Gambar Destinasi wajib diisi.',
            'imagedestination.url' => 'URL Gambar Destinasi harus berupa URL yang valid (contoh: https://...).',
            'imagedestination.max' => 'URL Gambar Destinasi maksimal 500 karakter.',
        ];
    }
}
