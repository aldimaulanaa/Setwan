@extends('layouts.app')

@section('title', 'Detail Media')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Media</h3>
        <div class="card-tools">
            <a href="{{ route('media.print', $media->id) }}" target="_blank" class="btn btn-sm btn-info">
                <i class="fas fa-print"></i> Print
            </a>
            <a href="{{ route('media.edit', $media->id) }}" class="btn btn-sm btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="200">Nomor</th>
                <td>{{ $media->nomor }}</td>
            </tr>
            <tr>
                <th>Tanggal</th>
                <td>{{ $media->tanggal->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <th>Nama Media</th>
                <td>{{ $media->nama_media }}</td>
            </tr>
            <tr>
                <th>Nama Redaksi</th>
                <td>{{ $media->nama_redaksi }}</td>
            </tr>
            <tr>
                <th>Nomor HP</th>
                <td>{{ $media->nomor_hp }}</td>
            </tr>
            <tr>
                <th>Keterangan</th>
                <td>{{ $media->keterangan ?? '-' }}</td>
            </tr>
            <tr>
                <th>Dibuat Pada</th>
                <td>{{ $media->created_at->format('d/m/Y H:i:s') }}</td>
            </tr>
            <tr>
                <th>Diupdate Pada</th>
                <td>{{ $media->updated_at->format('d/m/Y H:i:s') }}</td>
            </tr>
        </table>
    </div>
    <div class="card-footer">
        <a href="{{ route('media.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection