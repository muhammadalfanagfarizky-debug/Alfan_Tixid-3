@extends('templates.app')

@section('content')
<div class="container">
    <h1>Tambah Promo</h1>

    {{-- Tempat pesan error --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('staff.promos.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Promo</label>
            <input type="text" name="promo_code" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label>Tipe Diskon</label>
            <select name="type" class="form-control" required>
                <option value="percent" {{ old('type')=='percent' ? 'selected' : '' }}>Percent (%)</option>
                <option value="rupiah" {{ old('type')=='rupiah' ? 'selected' : '' }}>Rupiah (Rp)</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="discount" class="form-control" value="{{ old('amount') }}" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
