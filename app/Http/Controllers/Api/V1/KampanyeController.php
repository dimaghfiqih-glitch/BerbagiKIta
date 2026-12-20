<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\KampanyeResource;
use App\Models\Kampanye;
use Illuminate\Http\Request;

class KampanyeController extends Controller
{
    public function index()
    {
        $kampanye = Kampanye::with('kategori')
            ->latest()
            ->paginate(10);

        return KampanyeResource::collection($kampanye);
    }

    public function show(Kampanye $kampanye)
    {
        $kampanye->load('kategori');

        return new KampanyeResource($kampanye);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_kampanye_id' => ['required', 'exists:kategori_kampanye,id'],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
            'target_dana' => ['required', 'integer', 'min:1000'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_akhir' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['judul'])
            . '-' . \Illuminate\Support\Str::random(6);
        $validated['dana_terkumpul'] = 0;
        $validated['status'] = 'aktif';

        $kampanye = Kampanye::create($validated);
        $kampanye->load('kategori');

        return (new KampanyeResource($kampanye))
            ->response()
            ->setStatusCode(201);
    }

    public function destroy(Kampanye $kampanye)
    {
        if ($kampanye->donasis()->exists()) {
            return response()->json([
                'message' => 'Kampanye yang sudah memiliki donasi tidak dapat dihapus.',
            ], 422);
        }

        $kampanye->delete();

        return response()->json([
            'message' => 'Kampanye berhasil dihapus.',
        ]);
    }
}
