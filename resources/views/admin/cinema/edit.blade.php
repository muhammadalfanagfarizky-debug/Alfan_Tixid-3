@extends('templates.app')

@section('content')
    <div class="w-75 d-block mx-auto my-5 p-4">
        <h5 class="text-center my-3">Edit Data  Bioskop</h5>
        <form method="POST" action="{{ route('admin.cinemas.update', $cinema['id']) }}">
            @csrf
            {{--mengubah methode="POST jadi put seperti routenya--}}
            @method('PUT')
            <div class="mb-3">
                <lable for="name" class="form-lable">Nama Bioskop :</lable>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ $cinema['name'] }}">
                @error('name')
                    <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <div class="mb-3">
                <lable for="location" class="form-lable">Lokasi :</lable>
                <textarea id="location" cols="30" rows="5" class="form-control @error('location') is-invalid @enderror" name="location">{{ $cinema['location'] }}</textarea>
                @error('location')
                    <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Tambah Data</button>
        </form>
    </div>
@endsection
