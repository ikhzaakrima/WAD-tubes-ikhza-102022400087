@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Daftar Program Campaign</h3>
            <small class="text-muted">Sistem Crowdfunding & Donasi Sosial (Laravel MVC)</small>
        </div>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('campaigns.create') }}" class="btn btn-primary">+ Tambah Campaign</a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Kode</th>
                            <th>Judul Campaign</th>
                            <th>Kategori</th>
                            <th>Target Dana</th>
                            <th>Status</th>
                            @if(auth()->user()->role === 'admin')
                                <th class="text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($campaigns as $item)
                        <tr>
                            <td><span class="badge bg-secondary">{{ $item->kode_campaign }}</span></td>
                            <td>
                                <strong>{{ $item->judul_campaign }}</strong><br>
                                <small class="text-muted">{{ Str::limit($item->deskripsi, 70) }}</small>
                            </td>
                            <td>{{ $item->kategori }}</td>
                            <td>Rp {{ number_format($item->target_dana, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-{{ $item->status == 'Aktif' ? 'success' : ($item->status == 'Selesai' ? 'primary' : 'warning') }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            @if(auth()->user()->role === 'admin')
                            <td class="text-center">
                                <a href="{{ route('campaigns.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('campaigns.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus campaign ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data campaign.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection