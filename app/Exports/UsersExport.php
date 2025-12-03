<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsersExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0;
public function collection()
    {
        // Pilih kolom yang mau diexport
        return User::select('first_name', 'last_name', 'email', 'role', 'created_at', 'updated_at')->get();
    }

     public function map($user): array
    {
        return [
            ++$this->rowNumber,   // Kolom No
            $user->first_name,
            $user->last_name,
            $user->email,
            $user->role,
            $user->created_at,
            $user->updated_at,
        ];
    }


public function headings(): array
{
    return [
        'No',
        'First Name',
        'Last Name',
        'Email',
        'Role',
        'Created At',
        'Updated At',
    ];
}

}
