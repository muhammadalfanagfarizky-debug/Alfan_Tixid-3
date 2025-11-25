
@extends('templates.app')

@section('content')
<div class="container my-4">
    <h4>Daftar Promo</h4>
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('staff.promos.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
        <a href="{{ route('staff.promos.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
        <a href="{{route('staff.promos.create')}}" class="btn btn-success">Tambah Data</a>
    </div>
    <table class="table table-bordered" id="tablePromo">
        <thead>
            <tr>
                <th>#</th>
                <th>Kode Promo</th>
                <th>Total Potongan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>

        </tbody>
    </table>
</div>
@endsection

@push('script')
<script>
    $(function() {
        $('#tablePromo').DataTable({
              processing: true,
                serverSide: true,
                ajax: "{{ route('staff.datatables') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'promo_code', name: 'promo_code', orderable: true, searchable: true },
                    { data: 'discount', name: 'discount', orderable: true, searchable: true },
                    { data: 'btnActions', name: 'btnActions', orderable: false, searchable: false}
                ]
            })
        })
</script>

@endpush
