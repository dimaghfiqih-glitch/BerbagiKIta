<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\DonasiResource;
use App\Models\Donasi;
use Illuminate\Http\Request;

class DonasiController extends Controller
{
    public function index(Request $request)
    {
        $donasis = Donasi::with('kampanye', 'donatur')
            ->where('donatur_id', $request->user()->donatur?->id)
            ->latest()
            ->paginate(10);

        return DonasiResource::collection($donasis);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kampanye_id' => ['required', 'exists:kampanyes,id'],
            'jumlah_donasi' => ['required', 'integer', 'min:1000'],
            'nama_pengirim' => ['nullable', 'string', 'max:100'],
            'pesan' => ['nullable', 'string', 'max:1000'],
            'anonim' => ['nullable', 'boolean'],
        ]);

        $donatur = $request->user()->donatur;

        if (!$donatur) {
            return response()->json([
                'message' => 'Profil donatur belum tersedia.',
            ], 422);
        }

        $kampanye = \App\Models\Kampanye::findOrFail(
            $validated['kampanye_id']
        );

        if ($kampanye->status !== 'aktif') {
            return response()->json([
                'message' => 'Kampanye sudah tidak aktif.',
            ], 422);
        }

        $donasi = Donasi::create([
            'kampanye_id' => $kampanye->id,
            'donatur_id' => $donatur->id,
            'jumlah_donasi' => $validated['jumlah_donasi'],
            'nama_pengirim' => $validated['nama_pengirim']
                ?? $donatur->nama_lengkap,
            'pesan' => $validated['pesan'] ?? null,
            'anonim' => $validated['anonim'] ?? false,
            'status' => 'menunggu',
        ]);

        $donasi->load('kampanye');

        return (new DonasiResource($donasi))
            ->response()
            ->setStatusCode(201);
    }
}
