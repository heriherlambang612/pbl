<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PimpinanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'nama' => 'Furiansyah Dipraja',
            'username' => 'pimpinan1',
            'email' => 'furi@example.com',
            'password' => Hash::make('fury12345'),
            'role' => 'pimpinan',
        ]);
    }
}
