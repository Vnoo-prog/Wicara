@extends('layouts.admin')

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Laporan Pengaduan</h1>
                </div>
                <div class="col-sm-6 text-right">
                    @if (Auth::user()->level == 'masyarakat')
                        <a href="{{ route('pengaduan.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Buat Laporan
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="card">
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                @if (Auth::user()->level != 'masyarakat')
                                    <th>Pelapor</th>
                                @endif
                                <th>Isi Laporan</th>
                                <th>Foto</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pengaduans as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->tg_pengaduan }}</td>
                                    @if (Auth::user()->level != 'masyarakat')
                                        <td>{{ $item->user->nama }}</td>
                                    @endif
                                    <td>{{ Str::limit($item->isi_laporan, 30) }}</td>
                                    <td>
                                        @if ($item->foto)
                                            <img src="{{ asset('uploads/' . $item->foto) }}" alt="Foto" width="50">
                                        @else
                                            <span class="text-muted">Tidak ada</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->status == '0')
                                            <span class="badge badge-danger">Belum Diproses</span>
                                        @elseif($item->status == 'proses')
                                            <span class="badge badge-warning">Sedang Diproses</span>
                                        @else
                                            <span class="badge badge-success">Selesai</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('tanggapan.show', $item->id) }}"
                                            class="btn btn-sm btn-info">Detail</a>

                                        @php
                                            $bolehHapus = false;
                                            if (Auth::user()->level != 'masyarakat') {
                                                $bolehHapus = true; 
                                            } elseif ($item->status == '0') {
                                                $bolehHapus = true;
                                            }
                                        @endphp

                                        @if ($bolehHapus)
                                            <form action="{{ route('pengaduan.destroy', $item->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ Auth::user()->level != 'masyarakat' ? '7' : '6' }}" class="text-center">
                                        Belum ada data pengaduan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
