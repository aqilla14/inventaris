@extends('template/layout')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Barang Keluar</h3>
    </div>

    <form action="{{ route('barang-keluar.update', $data->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">
            <div class="form-group">
                <label>Barang</label>
                <select name="barang_id" class="form-control" required>
                    @foreach($barang as $b)
                        <option value="{{ $b->id }}"
                            {{ $data->barang_id == $b->id ? 'selected' : '' }}>
                            {{ $b->nama_barang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Jumlah</label>
                <input type="number" name="jumlah"
                       value="{{ $data->jumlah }}"
                       class="form-control" min="1" required>
            </div>

            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal"
                       value="{{ $data->tanggal }}"
                       class="form-control" required>
            </div>
        </div>

        <div class="card-footer">
            <button class="btn btn-warning">Update</button>
            <a href="{{ route('barang-keluar.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
