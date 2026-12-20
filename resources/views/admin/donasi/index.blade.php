@extends('layouts.crud')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Kelola Donasi</h2>
        <p class="text-muted">Periksa dan verifikasi donasi yang masuk ke BerbagiKita.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Donatur</th>
                        <th>Kampanye</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Bukti Transfer</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($donasis as $donasi)
                        <tr>
                            <td>{{ $loop->iteration + $donasis->firstItem() - 1 }}</td>

                            <td>
                                {{ $donasi->anonim ? 'Hamba Allah' : ($donasi->nama_pengirim ?? $donasi->donatur->nama_lengkap ?? 'Donatur') }}
                            </td>

                            <td>{{ $donasi->kampanye->judul ?? '-' }}</td>

                            <td>
                                Rp{{ number_format($donasi->jumlah_donasi, 0, ',', '.') }}
                            </td>

                            <td>{{ $donasi->created_at->format('d-m-Y') }}</td>

                            <td>
                                @if($donasi->bukti_transfer)
                                    <a href="{{ asset('storage/' . $donasi->bukti_transfer) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-info">
                                        Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>

                            <td>
                                @if($donasi->status === 'menunggu')
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @elseif($donasi->status === 'terverifikasi')
                                    <span class="badge bg-success">Terverifikasi</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>

                            <td>
                                @if($donasi->status === 'menunggu')
                                    <form action="{{ route('admin.donasi.verify', $donasi) }}"
                                          method="POST" class="mb-1"
                                          onsubmit="return confirm('Verifikasi donasi ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-success">Verifikasi</button>
                                    </form>

                                    <form action="{{ route('admin.donasi.reject', $donasi) }}"
                                          method="POST"
                                          onsubmit="return confirm('Tolak donasi ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-outline-danger">Tolak</button>
                                    </form>
                                @else
                                    <span class="text-muted">Sudah diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Belum ada data donasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $donasis->links() }}
    </div>

</div>
@endsection
