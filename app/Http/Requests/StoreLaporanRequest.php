<?php

namespace App\Http\Requests;

use App\Models\Laporan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kategori'      => ['required', Rule::in(Laporan::KATEGORI)],
            'deskripsi'     => ['required', 'string', 'min:10', 'max:2000'],
            'lokasi'        => ['required', 'string', 'max:255'],
            'latitude'      => ['required', 'numeric', 'between:-90,90'],
            'longitude'     => ['required', 'numeric', 'between:-180,180'],
            'waktu_laporan' => ['required', 'date', 'before_or_equal:now'],
            'foto'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'kategori'      => 'kategori permasalahan',
            'deskripsi'     => 'deskripsi kejadian',
            'lokasi'        => 'lokasi kejadian',
            'latitude'      => 'titik lokasi pada peta',
            'longitude'     => 'titik lokasi pada peta',
            'waktu_laporan' => 'waktu pelaporan',
            'foto'          => 'foto pendukung',
        ];
    }

    public function messages(): array
    {
        return [
            'required'              => ':attribute wajib diisi.',
            'in'                    => ':attribute tidak valid.',
            'min'                   => ':attribute minimal :min karakter.',
            'max.string'            => ':attribute maksimal :max karakter.',
            'foto.max'              => 'Ukuran foto maksimal 2 MB.',
            'foto.image'            => 'File harus berupa gambar.',
            'foto.mimes'            => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.uploaded'         => 'Foto gagal diunggah (maksimal 2 MB).',
            'latitude.required'     => 'Tandai lokasi kejadian pada peta.',
            'longitude.required'    => 'Tandai lokasi kejadian pada peta.',
            'latitude.between'      => 'Titik lokasi pada peta tidak valid.',
            'longitude.between'     => 'Titik lokasi pada peta tidak valid.',
            'date'                  => 'Format :attribute tidak valid.',
            'before_or_equal'       => ':attribute tidak boleh di masa depan.',
        ];
    }
}
