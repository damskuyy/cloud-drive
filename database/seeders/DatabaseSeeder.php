<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Tambahkan beberapa pengguna dengan atribut role
        User::create([
            'name' => 'Damar',
            'email' => 'damar@gmail.com',
            'password' => Hash::make('damar'),
            'level' => 'user',
        ]);
        User::create([
            'name' => 'Admin',
            'email' => 'admin@smktibazma.sch.id',
            'password' => Hash::make('adminbazma1992'),
            'level' => 'admin',
        ]);
    }
}
