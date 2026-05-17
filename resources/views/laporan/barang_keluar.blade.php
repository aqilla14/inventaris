@extends('template/layout')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Laporan Barang Masuk & Keluar</h4>
    </div>

    <div class="card-body">

        {{-- Filter Tanggal --}}
        <form method="GET" class="mb-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-3">
                    <input type="date" name="tanggal_awal" class="form-control" value="{{ request('tanggal_awal') }}" placeholder="Tanggal Awal">
                </div>
                <div class="col-md-3">
                    <input type="date" name="tanggal_akhir" class="form-control" value="{{ request('tanggal_akhir') }}" placeholder="Tanggal Akhir">
                </div>
                <div class="col-md-6 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('laporan.barang-masuk.pdf', request()->query()) }}" class="btn btn-danger">
                        <i class="fas fa-file-pdf me-1"></i> PDF
                    </a>
                </div>
            </div>
        </form>

        {{-- Tabel Laporan --}}
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Barang</th>
                        <th>Jumlah Masuk</th>
                        <th>Tanggal Masuk</th>
                        <th>Jumlah Keluar</th>
                        <th>Tanggal Keluar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $d)
                        <tr>
                            <td>{{ $d->jumlah_masuk ?? '-' }}</td>
                            <td>{{ $d->tanggal_masuk ? \Carbon\Carbon::parse($d->tanggal_masuk)->format('d-m-Y') : '-' }}</td>
                            <td>{{ $d->jumlah_keluar ?? '-' }}</td>
                            <td>{{ $d->tanggal_keluar ? \Carbon\Carbon::parse($d->tanggal_keluar)->format('d-m-Y') : '-' }}</td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Data tidak tersedia</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
