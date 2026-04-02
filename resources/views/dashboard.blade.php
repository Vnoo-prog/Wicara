@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Dashboard Utama</h1>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-primary card-outline">
                    <div class="card-body">
                        <h5 class="card-title">Selamat Datang, {{ Auth::user()->nama }}!</h5>
                        <p class="card-text mt-3">
                            Anda masuk ke dalam sistem sebagai <strong>{{ strtoupper(Auth::user()->level) }}</strong>.
                            Aplikasi Pengaduan Masyarakat "Wicara" siap digunakan untuk memantau dan melaporkan kejadian.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection