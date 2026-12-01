<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PasienExport implements FromCollection, WithHeadings, WithMapping
{
    private int $index = 0;

    public function collection(): Enumerable
    {
        return User::where('role', 'pasien')->get();
    }

    public function headings(): array
    {
        return ['No', 'No. RM', 'Nama', 'Email', 'No. KTP', 'No. HP', 'Alamat'];
    }

    public function map(mixed $row): array
    {
        return [
            ++$this->index,
            $row->no_rm ?? '-',
            $row->nama,
            $row->email,
            $row->no_ktp ?? '-',
            $row->no_hp ?? '-',
            $row->alamat ?? '-',
        ];
    }
}
