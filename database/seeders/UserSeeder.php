<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (!User::where('email', 'fachry@gmail.com')->exists()) {
            User::create([
                'name' => 'Fachry',
                'email' => 'fachry@gmail.com',
                'password' => Hash::make('12345678'),
            ]);
        }
    }
}
