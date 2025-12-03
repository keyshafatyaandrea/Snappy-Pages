<?php

namespace App\Exports;

use App\Models\Magazine;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MagazinesExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0;

    public function collection(): \Illuminate\Support\Collection
    {
        return Magazine::withTrashed()->with('category')->get();
    }

    public function map($magazine): array
    {
        return [
            ++$this->rowNumber,
            $magazine->title,
            $magazine->category->name ?? '-',
            $magazine->price,
            $magazine->created_at,
            $magazine->updated_at,
            $magazine->deleted_at,
        ];
    }

    public function headings(): array
    {
        return [
            'No',
            'Judul',
            'Kategori',
            'Harga',
            'Created At',
            'Updated At',
            'Deleted At',
        ];
    }
}