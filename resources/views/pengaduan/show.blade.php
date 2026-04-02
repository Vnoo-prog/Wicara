@extends('layouts.admin')

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Detail Pengaduan</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('pengaduan.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-5">
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Informasi Laporan</h3>
                            <div class="card-tools">
                                @if ($pengaduan->status == '0')
                                    <span class="badge badge-danger">Belum Diproses</span>
                                @elseif($pengaduan->status == 'proses')
                                    <span class="badge badge-warning">Proses</span>
                                @else
                                    <span class="badge badge-success">Selesai</span>
                                @endif
                            </div>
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
                            <div class="mt-2 text-center">
                                @if ($pengaduan->foto)
                                    <a href="{{ asset('uploads/' . $pengaduan->foto) }}" target="_blank">
                                        <img src="{{ asset('uploads/' . $pengaduan->foto) }}" class="img-fluid rounded shadow-sm" style="max-height: 300px">
                                    </a>
                                @else
                                    <p class="text-muted">Tidak ada lampiran foto.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-7">
                    @if (Auth::user()->level != 'masyarakat')
                        {{-- Logika Hak Akses Form --}}
                        @php
                            $bolehNanggapi = false;
                            if(Auth::user()->level == 'admin') {
                                $bolehNanggapi = true; // Admin bebas
                            } elseif($pengaduan->status != 'selesai') {
                                $bolehNanggapi = true; // Petugas hanya jika belum selesai
                            }
                        @endphp

                        @if($bolehNanggapi)
                            <div class="card card-success shadow">
                                <div class="card-header">
                                    <h3 class="card-title">Beri Tanggapan</h3>
                                </div>
                                <form action="{{ route('tanggapan.store', $pengaduan->id) }}" method="POST">
                                    @csrf
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label>Status Sekarang</label>
                                            <select name="status" class="form-control" required>
                                                <option value="proses" {{ $pengaduan->status == 'proses' ? 'selected' : '' }}>Proses</option>
                                                <option value="selesai" {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>Selesai (Kunci Laporan)</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Isi Tanggapan</label>
                                            <textarea name="tanggapan" class="form-control" rows="4" placeholder="Ketik tanggapan atau instruksi di sini..." required></textarea>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <button type="submit" class="btn btn-success float-right">
                                            <i class="fas fa-paper-plane"></i> Kirim Tanggapan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @else
                            <div class="alert alert-info shadow-sm">
                                <i class="icon fas fa-lock"></i> Laporan ini sudah berstatus <b>Selesai</b>. Form tanggapan dikunci untuk Petugas.
                            </div>
                        @endif
                    @endif

                    {{-- Menampilkan Riwayat Tanggapan --}}
                    <div class="card card-secondary">
                        <div class="card-header">
                            <h3 class="card-title">Riwayat Tanggapan</h3>
                        </div>
                        <div class="card-body p-0">
                            @forelse($pengaduan->tanggapans as $t)
                                <div class="px-3 py-3 border-bottom shadow-sm bg-light">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-primary font-weight-bold"><i class="fas fa-user-tie mr-1"></i> {{ $t->user->nama }}</span>
                                        <span class="text-muted small"><i class="fas fa-clock mr-1"></i> {{ $t->tg_tanggapan }}</span>
                                    </div>
                                    <p class="mb-0 mt-2 text-dark">{{ $t->tanggapan }}</p>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <i class="fas fa-comments fa-3x text-light mb-2"></i>
                                    <p class="text-muted">Belum ada tanggapan untuk laporan ini.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection