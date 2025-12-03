<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;                 
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run()
{
    User::updateOrCreate(
    ['email' => 'admin@gmail.com'],
    [
        'first_name' => 'Super',
        'last_name'  => 'Admin',
        'password'   => Hash::make('admin12345'),
        'role'       => 'admin',
    ]
);

}
}
