<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DonasiController extends Controller
{
    public function index()
    {
        $donasis = Donasi::with(['kampanye', 'donatur'])
            ->latest()
            ->paginate(10);

        return view('admin.donasi.index', compact('donasis'));
    }

    public function verify(Donasi $donasi)
    {
        DB::transaction(function () use ($donasi) {
            $donasi = Donasi::whereKey($donasi->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($donasi->status !== 'menunggu') {
                abort(422, 'Donasi sudah diproses sebelumnya.');
            }

            $kampanye = $donasi->kampanye()
                ->lockForUpdate()
                ->firstOrFail();

            $donasi->update([
                'status' => 'terverifikasi',
                'diverifikasi_oleh' => auth()->id(),
                'diverifikasi_pada' => now(),
            ]);

            $kampanye->dana_terkumpul += $donasi->jumlah_donasi;

            if (
                $kampanye->dana_terkumpul >= $kampanye->target_dana ||
                $kampanye->tanggal_akhir->lt(today())
            ) {
                $kampanye->status = 'selesai';
            }

            $kampanye->save();
        });

        return back()->with(
            'success',
            'Donasi berhasil diverifikasi dan dana kampanye telah diperbarui.'
        );
    }

    public function reject(Donasi $donasi)
    {
        if ($donasi->status !== 'menunggu') {
            return back()->with('error', 'Donasi sudah diproses sebelumnya.');
        }

        $donasi->update([
            'status' => 'ditolak',
            'diverifikasi_oleh' => auth()->id(),
            'diverifikasi_pada' => now(),
        ]);

        return back()->with('success', 'Donasi berhasil ditolak.');
    }
}
