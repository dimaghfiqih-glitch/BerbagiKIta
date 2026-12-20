@extends('layouts.crud')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Kelola Kampanye</h2>
            <p class="text-muted mb-0">Daftar kampanye donasi BerbagiKita</p>
        </div>
        <a href="{{ route('admin.kampanye.create') }}" class="btn btn-primary">
            + Tambah Kampanye
        </a>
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
                        <th>Kampanye</th>
                        <th>Kategori</th>
                        <th>Target Dana</th>
                        <th>Status</th>
                        <th width="220">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kampanyes as $kampanye)
                        <tr>
                            <td>{{ $loop->iteration + $kampanyes->firstItem() - 1 }}</td>
                            <td>
                                <div class="fw-semibold">{{ $kampanye->judul }}</div>
                                <small class="text-muted">{{ $kampanye->slug }}</small>
                            </td>
                            <td>{{ $kampanye->kategori->nama_kategori ?? '-' }}</td>
                            <td>Rp{{ number_format($kampanye->target_dana, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-{{ $kampanye->status === 'aktif' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($kampanye->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.kampanye.show', $kampanye) }}"
                                   class="btn btn-sm btn-outline-info">Detail</a>

                                <a href="{{ route('admin.kampanye.edit', $kampanye) }}"
                                   class="btn btn-sm btn-outline-primary">Edit</a>

                                <form action="{{ route('admin.kampanye.destroy', $kampanye) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus kampanye ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Belum ada data kampanye.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $kampanyes->links() }}
    </div>
</div>
@endsection
