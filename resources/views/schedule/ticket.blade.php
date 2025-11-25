@extends('templates.app')

@section('content')

     <div class="container card my-5 p-4">
        <div class="card-body">
            <div class="d-flex justify-content-end">
                <a href="{{ route('tickets.export.pdf', $ticket['id'])}}" class="btn btn-danger">Unduh (.pdf)</a>

            </div>
            <div class="d-flex flex-wrap justify-content-center gap-3">

                @foreach ($ticket['rows_of_seats'] as $Kursi)
                <div class="p-2">
                    <div class="d-flex justify-content-center">
                        <b>{{ $ticket['schedule']['cinema']['name'] }}</b>
                    </div>
                    <hr>
                    <b>{{ $ticket['schedule']['movie']['title'] }}</b>
                    <br>
                    <p>Tanggal : {{ \Carbon\Carbon::parse($ticket['ticketPayment']['booked_date'])->format('d F, Y') }}</p>
                    <p>Waktu : {{ \Carbon\Carbon::parse($ticket['hour'])->format('H:i') }}</p>
                    <p>Kursi : {{ $Kursi }}</p>
                    <p>Harga : Rp. {{ number_format($ticket['schedule']['price'], 0,',', '.')}}</p>
                </div>

                @endforeach

            </div>

        </div>

     </div>
@endsection
