@extends('layouts.app')

@section('title', 'Data Media')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Media</h3>
        <div class="card-tools">
            <a href="{{ route('media.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Media
            </a>
            <a href="{{ route('media.print-all') }}" target="_blank" class="btn btn-success btn-sm">
                <i class="fas fa-print"></i> Print Semua
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor</th>
                        <th>Tanggal</th>
                        <th>Nama Media</th>
                        <th>Nama Redaksi</th>
                        <th>Nomor HP</th>
                        <th>Keterangan</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($media as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nomor }}</td>
                        <td>{{ $item->tanggal->format('d/m/Y') }}</td>
                        <td>{{ $item->nama_media }}</td>
                        <td>{{ $item->nama_redaksi }}</td>
                        <td>{{ $item->nomor_hp }}</td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                        <td>
                            <a href="{{ route('media.print', $item->id) }}" target="_blank" class="btn btn-sm btn-info">
                                <i class="fas fa-print"></i>
                            </a>
                            <a href="{{ route('media.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('media.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $media->links() }}
        </div>
    </div>
</div>
@endsection