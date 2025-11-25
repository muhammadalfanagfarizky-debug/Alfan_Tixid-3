<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class UserExport implements FromCollection, WithHeadings, WithMapping
{

    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //memanggil data yng bakal di munculin di excel
        return User::all();
    }


    //menentuka header data (th)

    public function headings(): array
    {
        return ['no', 'nama', 'email', 'role', 'tanggal dibuat'];
    }

    public function map($user): array
    {
        return[
            //menambahkan sebanyak satu setiap data dari $key = 0 di atas
            ++$this->key,
           $user->name,
           $user->email,
           $user->role,
           Carbon::parse($user->created_at)->format('d-m-Y')
        ];
    }
}
