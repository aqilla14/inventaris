@extends('template/layout')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header d-flex justify-content-between align-items-center bg-danger text-white">
                <h5 class="mb-0">Data Barang Keluar</h5>
                <a href="{{ route('barang-keluar.create') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-plus"></i> Tambah Barang Keluar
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
                            <td>{{ $d->jumlah_keluar }}</td>
                            <td>{{ $d->tanggal_keluar }}</td>
                            <td>
                                <div class>
                                    <a href="{{ route('barang-keluar.edit', $d->id) }}" 
                                       class="btn  btn-warning btn-sm" class="btn btn-warning btn-sm">Edit</a>
                                    </a>
                                    <form action="{{ route('barang-keluar.destroy', $d->id) }}" method="POST" style="display:inline">
                                        @csrf
                                        @method('DELETE') 
                                                 <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus data barang keluar ini?')">Hapus</button>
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
