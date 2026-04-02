@extends('layouts.admin')

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Detail Pengaduan</h1>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-5">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Informasi Laporan</h3>
                        </div>
                        <div class="card-body">
                            <strong><i class="fas fa-user mr-1"></i> Pelapor</strong>
                            <p class="text-muted">{{ $pengaduan->user->nama }} ({{ $pengaduan->user->nik }})</p>
                            <hr>
                            <strong><i class="fas fa-calendar mr-1"></i> Tanggal</strong>
                            <p class="text-muted">{{ $pengaduan->tg_pengaduan }}</p>
                            <hr>
                            <strong><i class="fas fa-file-alt mr-1"></i> Isi Laporan</strong>
                            <p class="text-muted">{{ $pengaduan->isi_laporan }}</p>
                            <hr>
                            <strong><i class="fas fa-image mr-1"></i> Lampiran Foto</strong>
                            <div class="mt-2">
                                @if ($pengaduan->foto)
                                    <img src="{{ asset('uploads/' . $pengaduan->foto) }}"
                                        class="img-fluid rounded shadow-sm">
                                @else
                                    <p class="text-muted">Tidak ada lampiran foto.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-7">
                    @if (Auth::user()->level != 'masyarakat')

                        <div class="card card-secondary">
                            <div class="card-header">
                                <h3 class="card-title">Riwayat Tanggapan</h3>
                            </div>
                            <div class="card-body px-0 py-2">
                                @forelse($pengaduan->tanggapans as $t)
                                    <div class="px-3 py-2 border-bottom">
                                        <span class="text-primary font-weight-bold">{{ $t->user->nama }}</span>
                                        <span class="text-muted small">({{ $t->tg_tanggapan }})</span>
                                        <p class="mb-0 mt-1">{{ $t->isi_tanggapan }}</p>
                                    </div>
                                @empty
                                    <p class="text-center text-muted mt-3">Belum ada tanggapan.</p>
                                @endforelse
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection