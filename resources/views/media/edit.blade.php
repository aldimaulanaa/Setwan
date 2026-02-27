@extends('layouts.app')

@section('title', 'Edit Media')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Edit Media</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('media.update', $media->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label>Nomor <span class="text-danger">*</span></label>
                <input type="text" name="nomor" class="form-control @error('nomor') is-invalid @enderror" 
                       value="{{ old('nomor', $media->nomor) }}" placeholder="Masukkan nomor media" required>
                @error('nomor')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
                <small class="text-muted">Nomor harus unique / tidak boleh sama dengan data lain</small>
            </div>

            <div class="form-group">
                <label>Tanggal <span class="text-danger">*</span></label>
                <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" 
                       value="{{ old('tanggal', $media->tanggal->format('Y-m-d')) }}" required>
                @error('tanggal')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Nama Media <span class="text-danger">*</span></label>
                <input type="text" name="nama_media" class="form-control @error('nama_media') is-invalid @enderror" 
                       value="{{ old('nama_media', $media->nama_media) }}" placeholder="Masukkan nama media" required>
                @error('nama_media')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Nama Redaksi <span class="text-danger">*</span></label>
                <input type="text" name="nama_redaksi" class="form-control @error('nama_redaksi') is-invalid @enderror" 
                       value="{{ old('nama_redaksi', $media->nama_redaksi) }}" placeholder="Masukkan nama redaksi" required>
                @error('nama_redaksi')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Nomor HP <span class="text-danger">*</span></label>
                <input type="text" name="nomor_hp" class="form-control @error('nomor_hp') is-invalid @enderror" 
                       value="{{ old('nomor_hp', $media->nomor_hp) }}" placeholder="Masukkan nomor HP" required>
                @error('nomor_hp')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" 
                          rows="3" placeholder="Masukkan keterangan (opsional)">{{ old('keterangan', $media->keterangan) }}</textarea>
                @error('keterangan')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="{{ route('media.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection