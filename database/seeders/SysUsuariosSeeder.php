<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SysUsuariosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sys_usuarios')->insert([
            [
                'nombre' => 'NexaEnergy',
                'email' => 'nexae@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('NexaEnergy2026'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
