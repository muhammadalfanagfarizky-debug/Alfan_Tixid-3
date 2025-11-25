<?php

namespace App\Exports;

use App\Models\Promo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PromoExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Promo::all();
    }

    //menentuka header data (th)

    public function headings(): array
    {
        return ['no', 'Kode promo', 'Total potongan'];
    }

    public function map($promo): array
    {
        return[
            //menambahkan sebanyak satu setiap data dari $key = 0 di atas
            ++$this->key,
            $promo->promo_code,
            ($promo->type == 'rupiah' ? 'Rp': '') . number_format($promo->discount, 0,',',',') . ($promo->type == 'percent' ? '%' : ''),
        ];
    }
}
