@extends('template/layout')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data User</h5>
                <a href="{{ route('user.create') }}" class="btn  btn-success btn-sm">
                 Tambah User
                </a>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $u)
                        <tr class="text-center">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>{{ $u->role }}</td>
                            <td>
                              <a href="{{ route('user.edit', $u->id) }}" class="btn btn-warning btn-sm">Edit</a> 
                              <form action="{{ route('user.destroy', $u->id) }}" method="POST" class="d-inline">
                                 @csrf @method('DELETE') 
                                 <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus user?')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
