<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateAdminLaporanRequest;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    public function show(Laporan $laporan)
    {
        return view('admin.laporan.show', [
            'laporan'  => $laporan,
            'statuses' => Laporan::STATUS,
        ]);
    }

    public function update(Request $request, Laporan $laporan)
    {
        $data = $request->validate([
            'status'        => ['required', Rule::in(array_keys(Laporan::STATUS))],
            'catatan_admin' => ['nullable', 'string', 'max:1000', 'required_if:status,ditolak'],
        ], [
            'status.required'            => 'Status wajib dipilih.',
            'status.in'                  => 'Status tidak valid.',
            'catatan_admin.required_if'  => 'Catatan wajib diisi jika laporan ditolak.',
            'catatan_admin.max'          => 'Catatan maksimal :max karakter.',
        ]);

        $laporan->update($data);

        return redirect()
            ->route('admin.laporan.show', $laporan)
            ->with('success', 'Status laporan berhasil diperbarui.');
    }

    public function updateData(UpdateAdminLaporanRequest $request, Laporan $laporan)
    {
        $data = $request->validated();
        $fotoLama = $laporan->foto;

        if ($request->hasFile('foto')) {
            $fotoBaru = $request->file('foto')->store('laporan', 'public');

            if (! $fotoBaru) {
                return back()
                    ->withErrors(['foto' => 'Foto gagal disimpan.'])
                    ->withInput();
            }

            $data['foto'] = $fotoBaru;
        }

        $laporan->update($data);

        if (isset($data['foto']) && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()
            ->route('admin.laporan.show', $laporan)
            ->with('success', 'Data laporan warga berhasil diperbarui.');
    }
}
