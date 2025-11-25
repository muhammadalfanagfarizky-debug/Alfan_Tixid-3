<?php

namespace App\Exports;

use App\Models\Schedule;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ScheduleExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Schedule::all();
    }

     public function headings(): array
    {
        return ['no', 'nama bioskop', 'judul film', 'jamtayang', 'Harga'];
    }

    public function map($schedule): array{

        return[
            ++$this->key,
            $schedule->cinema ? $schedule->cinema->name : '-',
            $schedule->movie ? $schedule->cinema->name : '-',
            $schedule->hours,
            $price = 'Rp.' . number_format($schedule->price, 0, ',', '.')

        ];
    }
}
