<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@colab.dinus.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Resha',
            'email' => 'resha@colab.dinus.id',
            'password' => Hash::make('resha'),
            'role' => 'customer',
        ]);
 
        User::create([
            'name' => 'Colab',
            'email' => 'colab@colab.dinus.id',
            'password' => Hash::make('colab'),
            'role' => 'customer',
        ]);
 
        User::create([
            'name' => 'Dinus',
            'email' => 'dinus@colab.dinus.id',
            'password' => Hash::make('dinus'),
            'role' => 'customer',
        ]);
    }
}
