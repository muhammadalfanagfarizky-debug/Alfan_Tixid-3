<?php

namespace App\Exports;

use App\Models\Cinema;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CinemaExport implements FromCollection, WithHeadings, WithMapping
{

    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //memanggil data yng bakal di munculin di excel
        return Cinema::all();
    }


    //menentuka header data (th)

    public function headings(): array
    {
        return ['no', 'Nama  Bioskop', 'Lokasi'];
    }

    public function map($Cinema): array
    {
        return[
            //menambahkan sebanyak satu setiap data dari $key = 0 di atas
            ++$this->key,
           $Cinema->name,
           $Cinema->location,
        ];
    }
}

