@extends('template/layout')

@section('content')
<form action="{{ route('user.update', $user->id) }}" method="POST">
@csrf
@method('PUT')

<div class="card">
    <div class="card-header">Edit User</div>
    <div class="card-body">

        <input type="text" name="name" value="{{ $user->name }}" class="form-control mb-2">
        <input type="email" name="email" value="{{ $user->email }}" class="form-control mb-2">
        <input type="password" name="password" class="form-control mb-2"
               placeholder="Kosongkan jika tidak diubah">

        <select name="role" class="form-control">
            <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
            <option value="petugas" {{ $user->role=='petugas'?'selected':'' }}>Petugas</option>
        </select>

    </div>
    <div class="card-footer">
        <button class="btn btn-warning">Update</button>
    </div>
</div>
</form>
@endsection
