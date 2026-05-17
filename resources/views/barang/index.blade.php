@extends('template/layout') <!-- sesuaikan dengan layoutmu -->

@section('content')
<div class="row">
    <div class="col-12">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Data Cuti</h3>
            <a href="{{ route('cuti.create') }}" class="btn btn-primary btn-sm">
                Tambah Cuti
            </a>
        </div>

        {{-- SEARCH --}}
        <form method="GET" action="{{ route('cuti.index') }}" class="mb-3">
            <div class="input-group">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari nama karyawan..."
                       value="{{ request('search') }}"
                       autocomplete="off">
                <button class="btn btn-primary">Cari</button>
            </div>
        </form>

        {{-- LIST CUTI --}}
        <div class="row">
            @forelse ($izin_cuti as $cuti)
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $cuti->nama }}</h5>
                            <p class="card-text">
                                <strong>Tanggal Cuti:</strong> {{ $cuti->tanggal_cuti }}<br>
                                <strong>Jumlah Hari:</strong> {{ $cuti->jumlah_cuti }}<br>
                                <strong>Alasan:</strong> {{ $cuti->alasan }}<br>
                                <strong>Status:</strong> 
                                <span class="badge 
                                    {{ $cuti->status == 'Menunggu' ? 'bg-warning' : ($cuti->status == 'Disetujui' ? 'bg-success' : 'bg-danger') }}">
                                    {{ $cuti->status }}
                                </span>
                            </p>
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('cuti.edit', $cuti->id) }}" class="btn btn-warning btn-sm">
                                    Edit
                                </a>
                                <form action="{{ route('cuti.destroy', $cuti->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" 
                                            onclick="return confirm('Hapus data cuti?')">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted">
                    Data cuti belum tersedia
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
