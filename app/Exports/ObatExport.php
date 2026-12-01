<?php

namespace App\Exports;

use App\Models\Obat;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ObatExport implements FromCollection, WithHeadings, WithMapping
{
    private int $index = 0;

    public function collection(): Enumerable
    {
        return Obat::all();
    }

    public function headings(): array
    {
        return ['No', 'Nama Obat', 'Kemasan', 'Stok', 'Harga'];
    }

    public function map(mixed $row): array
    {
        return [
            ++$this->index,
            $row->nama_obat,
            $row->kemasan ?? '-',
            $row->stok,
            $row->harga,
        ];
    }
}
