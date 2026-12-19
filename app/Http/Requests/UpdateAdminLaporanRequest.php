<?php

namespace App\Http\Requests;

use App\Models\Laporan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAdminLaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kategori'      => ['required', Rule::in(Laporan::KATEGORI)],
            'lokasi'        => ['required', 'string', 'max:255'],
            'deskripsi'     => ['required', 'string', 'min:10', 'max:2000'],
            'waktu_laporan' => ['required', 'date', 'before_or_equal:now'],
            'latitude'      => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude'     => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'foto'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'kategori'      => 'kategori permasalahan',
            'lokasi'        => 'lokasi kejadian',
            'deskripsi'     => 'deskripsi kejadian',
            'waktu_laporan' => 'waktu pelaporan',
            'latitude'      => 'titik lokasi pada peta',
            'longitude'     => 'titik lokasi pada peta',
            'foto'          => 'foto pendukung',
        ];
    }

    public function messages(): array
    {
        return [
            'required'          => ':attribute wajib diisi.',
            'in'                => ':attribute tidak valid.',
            'min.string'        => ':attribute minimal :min karakter.',
            'max.string'        => ':attribute maksimal :max karakter.',
            'before_or_equal'   => ':attribute tidak boleh di masa depan.',
            'latitude.required_with'  => 'Titik lokasi pada peta harus memiliki latitude dan longitude.',
            'longitude.required_with' => 'Titik lokasi pada peta harus memiliki latitude dan longitude.',
            'latitude.between'  => 'Latitude harus berada di antara -90 dan 90.',
            'longitude.between' => 'Longitude harus berada di antara -180 dan 180.',
            'foto.image'        => 'File harus berupa gambar.',
            'foto.mimes'        => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max'          => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
