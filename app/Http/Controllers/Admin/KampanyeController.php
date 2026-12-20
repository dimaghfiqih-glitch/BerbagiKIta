<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKampanyeRequest;
use App\Http\Requests\UpdateKampanyeRequest;
use App\Models\Kampanye;
use App\Models\KategoriKampanye;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KampanyeController extends Controller
{
    public function index()
    {
        $kampanyes = Kampanye::with('kategori')
            ->latest()
            ->paginate(10);

        return view('admin.kampanye.index', compact('kampanyes'));
    }

    public function create()
    {
        $kategori = KategoriKampanye::orderBy('nama_kategori')->get();

        return view('admin.kampanye.create', compact('kategori'));
    }

    public function store(StoreKampanyeRequest $request)
    {
        $data = $request->validated();

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')
                ->store('kampanye', 'public');
        }

        Kampanye::create([
            'kategori_kampanye_id' => $data['kategori_kampanye_id'],
            'user_id' => $request->user()->id,
            'judul' => $data['judul'],
            'slug' => Str::slug($data['judul']) . '-' . Str::lower(Str::random(6)),
            'deskripsi' => $data['deskripsi'],
            'target_dana' => $data['target_dana'],
            'dana_terkumpul' => 0,
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_akhir' => $data['tanggal_akhir'],
            'gambar' => $gambar,
            'status' => 'aktif',
        ]);

        return redirect()
            ->route('admin.kampanye.index')
            ->with('success', 'Kampanye berhasil ditambahkan.');
    }

    public function show(Kampanye $kampanye)
    {
        $kampanye->load(['kategori', 'pembuat']);

        return view('admin.kampanye.show', compact('kampanye'));
    }

    public function edit(Kampanye $kampanye)
    {
        $kategori = KategoriKampanye::orderBy('nama_kategori')->get();

        return view('admin.kampanye.edit', compact('kampanye', 'kategori'));
    }

    public function update(UpdateKampanyeRequest $request, Kampanye $kampanye)
    {
        $data = $request->validated();

        $gambarLama = $kampanye->gambar;

        if ($request->hasFile('gambar')) {
            $gambarBaru = $request->file('gambar')
                ->store('kampanye', 'public');

            if ($gambarLama) {
                Storage::disk('public')->delete($gambarLama);
            }

            $gambarLama = $gambarBaru;
        }

        $kampanye->update([
            'kategori_kampanye_id' => $data['kategori_kampanye_id'],
            'judul' => $data['judul'],
            'slug' => Str::slug($data['judul']) . '-' . Str::lower(Str::random(6)),
            'deskripsi' => $data['deskripsi'],
            'target_dana' => $data['target_dana'],
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_akhir' => $data['tanggal_akhir'],
            'gambar' => $gambarLama,
        ]);

        return redirect()
            ->route('admin.kampanye.index')
            ->with('success', 'Kampanye berhasil diperbarui.');
    }

    public function destroy(Kampanye $kampanye)
    {
        if ($kampanye->donasis()->exists()) {
            return redirect()
                ->route('admin.kampanye.index')
                ->with('error', 'Kampanye tidak dapat dihapus karena sudah memiliki data donasi.');
        }

        if ($kampanye->gambar) {
            Storage::disk('public')->delete($kampanye->gambar);
        }

        $kampanye->delete();

        return redirect()
            ->route('admin.kampanye.index')
            ->with('success', 'Kampanye berhasil dihapus.');
    }
}
