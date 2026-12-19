<?php

namespace App\Http\Requests;

use App\Models\Laporan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilterLaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kategori' => ['nullable', Rule::in(Laporan::KATEGORI)],
            'status'   => ['nullable', Rule::in(array_keys(Laporan::STATUS))],
            'dari'     => ['nullable', 'date'],
            'sampai'   => ['nullable', 'date', 'after_or_equal:dari'],
        ];
    }

    public function messages(): array
    {
        return [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
            'date'                  => 'Format tanggal tidak valid.',
            'in'                    => 'Pilihan filter tidak valid.',
        ];
    }

    /** Filter yang sudah divalidasi dan tidak kosong. */
    public function filters(): array
    {
        return array_filter(
            $this->safe()->only(['kategori', 'status', 'dari', 'sampai']),
            fn ($v) => filled($v)
        );
    }
}
