@extends('template/layout')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <h5 class="mb-0">Data Barang Masuk</h5>
                <a href="{{ route('barang-masuk.create') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-plus"></i> Tambah Barang Masuk
                </a>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $d)
                        <tr class="text-center">
                            <td>{{ ($data->currentPage()-1)*$data->perPage()+$loop->iteration }}</td>
                            <td>{{ $d->barang->nama_barang }}</td>
                            <td>{{ $d->jumlah_masuk }}</td>
                            <td>{{ $d->tanggal_masuk }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('barang-masuk.edit', $d->id) }}" 
                                       class="btn btn-warning btn-sm">Edit</a>
                                    </a>
                                    <form action="{{ route('barang-masuk.destroy', $d->id) }}" method="POST" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus data barang masuk ini?')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $data->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
