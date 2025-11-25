@extends('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif

        <h5 class="mb-3">Data Film (Sampah)</h5>

        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Status Aktif</th>
                <th>Aksi</th>
            </tr>

            @foreach ($movie as $key => $item)
                <tr>
                    <th>{{ $key + 1 }}</th>
                    <th>
                        @if ($item->poster)
                            <img src="{{ asset('storage/' . $item->poster) }}" width="120">
                        @else
                            <span>-</span>
                        @endif
                    </th>
                    <th>{{ $item->title }}</th>
                    <th>
                        @if ($item->actived == 1)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Non Aktif</span>
                        @endif
                    </th>
                    <th class="d-flex">
                        <form action="{{ route('admin.movies.restore', $item->id) }}" method="POST" class="me-2">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-primary">Kembalikan</button>
                        </form>

                        <form action="{{ route('admin.movies.delete_permanent', $item->id) }}" method="POST">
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
