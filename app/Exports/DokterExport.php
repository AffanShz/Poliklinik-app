<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DokterExport implements FromCollection, WithHeadings, WithMapping
{
    private int $index = 0;

    public function collection(): Enumerable
    {
        return User::where('role', 'dokter')->with('poli')->get();
    }

    public function headings(): array
    {
        return ['No', 'Nama', 'Email', 'No. KTP', 'No. HP', 'Alamat', 'Poli'];
    }

    public function map(mixed $row): array
    {
        return [
            ++$this->index,
            $row->nama,
            $row->email,
            $row->no_ktp ?? '-',
            $row->no_hp ?? '-',
            $row->alamat ?? '-',
            $row->poli?->nama_poli ?? '-',
        ];
    }
}
