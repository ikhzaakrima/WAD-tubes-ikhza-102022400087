@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">{{ isset($campaign) ? 'Edit Program Campaign' : 'Tambah Program Campaign Baru' }}</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ isset($campaign) ? route('campaigns.update', $campaign->id) : route('campaigns.store') }}" method="POST">
                        @csrf
                        @if(isset($campaign))
                            @method('PUT')
                        @endif

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Kode Campaign</label>
                                <input type="text" name="kode_campaign" class="form-control @error('kode_campaign') is-invalid @enderror" placeholder="CMP-001" value="{{ old('kode_campaign', $campaign->kode_campaign ?? '') }}" required>
                                @error('kode_campaign')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Judul Campaign</label>
                                <input type="text" name="judul_campaign" class="form-control @error('judul_campaign') is-invalid @enderror" value="{{ old('judul_campaign', $campaign->judul_campaign ?? '') }}" required>
                                @error('judul_campaign')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Kategori Bantuan</label>
                                <select name="kategori" class="form-select" required>
                                    @foreach(['Bencana Alam', 'Kesehatan', 'Pendidikan', 'Infrastruktur Sosial'] as $kat)
                                        <option value="{{ $kat }}" {{ old('kategori', $campaign->kategori ?? '') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Target Dana (Rp)</label>
                                <input type="number" name="target_dana" class="form-control @error('target_dana') is-invalid @enderror" value="{{ old('target_dana', $campaign->target_dana ?? '') }}" required>
                                @error('target_dana')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Narasi Deskripsi</label>
                            <textarea name="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi', $campaign->deskripsi ?? '') }}</textarea>
                            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                @foreach(['Aktif', 'Selesai', 'Draft'] as $st)
                                    <option value="{{ $st }}" {{ old('status', $campaign->status ?? 'Aktif') == $st ? 'selected' : '' }}>{{ $st }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('campaigns.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan Campaign</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection