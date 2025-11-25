@extends('templates.app')

@section('content')
    <div class="container mt-3">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
         @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
         <h5 class="mb-3">Data Petugas (Sampah)</h5>
        @php
            $roleColors = [
                'admin' => 'danger',
                'staff' => 'primary',
                'user' => 'success'
            ]
        @endphp
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
            {{-- $users dapat dari compact --}}
            {{-- foreach karena $users pake ::all() datanya lebih dari satu dan berbentuk array --}}
            @foreach ($user as $key => $item )
                <tr>
                    {{-- key -> index array dari 0 --}}
                    <td>{{ $key+1 }}</td>
                    {{-- name dan email dari fillable --}}
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->email }}</td>
                    <td>
                        <span class="badge bg-{{$roleColors[$item->role] ?? 'secondary'}}">
                            {{ucfirst($item->role)}}
                        </span>
                    </td>
                    <th class="d-flex">
                        <form action="{{ route('admin.users.restore', $item->id) }}" method="POST" class="me-2">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-primary">Kembalikan</button>
                        </form>

                        <form action="{{ route('admin.users.delete_permanent', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Hapus Permanen</button>
                        </form>
                    </th>
                </tr>
            @endforeach

        </table>
    </div>
@endsection
