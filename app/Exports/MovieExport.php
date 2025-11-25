<?php

namespace App\Exports;

use App\Models\Movie;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

use Carbon\Carbon;

class MovieExport implements FromCollection, WithHeadings, WithMapping
{

    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //memanggil data yng bakal di munculin di excel
        return Movie::all();
    }


    //menentuka header data (th)

    public function headings(): array
    {
        return ['no', 'judul film', 'durasi', 'genre', 'sutradara', 'usia minimal', 'poster', 'sinopisis'];
    }

    public function map($movie): array
    {
        return[
            //menambahkan sebanyak satu setiap data dari $key = 0 di atas
            ++$this->key,
            $movie->title,
            //format: 01 jam 30 menit, data asal : 01:00:00
            //parse() : mengambil data tangga;/jam yang akan dimanipulasi
            //format() : menentukan format tanggal/jam
            Carbon::parse($movie->duration)->format('H') . "Jam" . Carbon::parse($movie->duration)->format('i') . "Menit",
            $movie->genre,
            $movie->director,
            //format : usia -> 17+
            $movie->age_rating . "+",
            //asset() : link buat liat gambar
            asset('storage/') . "/" . $movie->poster,
            $movie->description
        ];
    }
}
