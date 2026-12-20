@extends('layouts.crud')

@section('content')
<div class="container py-4">
    <a href="{{ route('admin.kampanye.index') }}" class="text-decoration-none">
        ← Kembali ke Kampanye
    </a>

    <div class="card border-0 shadow-sm mt-3">
        @if($kampanye->gambar)
            <img src="{{ asset('storage/' . $kampanye->gambar) }}"
                 class="card-img-top"
                 alt="Gambar kampanye"
                 style="max-height: 350px; object-fit: cover;">
        @endif

        <div class="card-body p-4">
            <span class="badge bg-success mb-2">
                {{ ucfirst($kampanye->status) }}
            </span>

            <h2 class="fw-bold">{{ $kampanye->judul }}</h2>

            <p class="text-muted">
                Kategori: {{ $kampanye->kategori->nama_kategori ?? '-' }}
            </p>

            <hr>

            <h5>Deskripsi</h5>
            <p>{{ $kampanye->deskripsi }}</p>

            <div class="row mt-4">
                <div class="col-md-4 mb-3">
                    <small class="text-muted">Target Dana</small>
                    <h5>Rp{{ number_format($kampanye->target_dana, 0, ',', '.') }}</h5>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Dana Terkumpul</small>
                    <h5>Rp{{ number_format($kampanye->dana_terkumpul, 0, ',', '.') }}</h5>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Pembuat</small>
                    <h5>{{ $kampanye->pembuat->name ?? '-' }}</h5>
                </div>
            </div>

            <p class="mb-1">
                <strong>Tanggal Mulai:</strong>
                {{ $kampanye->tanggal_mulai->format('d-m-Y') }}
            </p>

            <p>
                <strong>Tanggal Akhir:</strong>
                {{ $kampanye->tanggal_akhir->format('d-m-Y') }}
            </p>

            <a href="{{ route('admin.kampanye.edit', $kampanye) }}"
               class="btn btn-primary mt-2">Edit Kampanye</a>
        </div>
    </div>
</div>
@endsection
