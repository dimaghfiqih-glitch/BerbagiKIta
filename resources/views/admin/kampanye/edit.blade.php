@extends('layouts.crud')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <a href="{{ route('admin.kampanye.index') }}" class="text-decoration-none">
            ← Kembali ke Kampanye
        </a>
        <h2 class="fw-bold mt-3">Edit Kampanye</h2>
        <p class="text-muted">Perbarui informasi kampanye donasi.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.kampanye.update', $kampanye) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Kampanye</label>
                    <input type="text" name="judul"
                           class="form-control @error('judul') is-invalid @enderror"
                           value="{{ old('judul', $kampanye->judul) }}">
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="kategori_kampanye_id"
                            class="form-select @error('kategori_kampanye_id') is-invalid @enderror">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $item)
                            <option value="{{ $item->id }}"
                                {{ old('kategori_kampanye_id', $kampanye->kategori_kampanye_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_kampanye_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi Kampanye</label>
                    <textarea name="deskripsi" rows="5"
                              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $kampanye->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Target Dana (Rupiah)</label>
                    <input type="number" name="target_dana"
                           class="form-control @error('target_dana') is-invalid @enderror"
                           value="{{ old('target_dana', $kampanye->target_dana) }}"
                           min="1000">
                    @error('target_dana')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai"
                               class="form-control @error('tanggal_mulai') is-invalid @enderror"
                               value="{{ old('tanggal_mulai', $kampanye->tanggal_mulai?->format('Y-m-d')) }}">
                        @error('tanggal_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir"
                               class="form-control @error('tanggal_akhir') is-invalid @enderror"
                               value="{{ old('tanggal_akhir', $kampanye->tanggal_akhir?->format('Y-m-d')) }}">
                        @error('tanggal_akhir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                @if($kampanye->gambar)
                    <div class="mb-3">
                        <label class="form-label fw-semibold d-block">Gambar Saat Ini</label>
                        <img src="{{ asset('storage/' . $kampanye->gambar) }}"
                             alt="Gambar kampanye"
                             class="img-thumbnail"
                             style="max-width: 220px;">
                    </div>
                @endif

                <div class="mb-4">
                    <label class="form-label fw-semibold">Ganti Gambar (Opsional)</label>
                    <input type="file" name="gambar"
                           accept=".jpg,.jpeg,.png"
                           class="form-control @error('gambar') is-invalid @enderror">
                    <small class="text-muted">JPG, JPEG, PNG. Maksimal 2 MB.</small>
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.kampanye.index') }}"
                       class="btn btn-light">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
