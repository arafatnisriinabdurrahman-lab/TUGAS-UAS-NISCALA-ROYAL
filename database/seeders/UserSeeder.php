<?php
 
namespace Database\Seeders;
 
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
 
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun petugas perpustakaan (admin)
        User::updateOrCreate(
        ['email'    => 'admin@niscala.test'],
        ['name'     => 'Admin Niscala',
            'password' => Hash::make('password'),   // otomatis di-hash oleh cast 'hashed' pada Model User
            'role'     => 'admin',
        ]);
 
        // Akun anggota perpustakaan (user biasa)
        User::updateOrCreate(
        ['email'    => 'user@niscala.test'] ,
        ['name'     => 'Yuta Anggota',
            'password' => 'password',
            'role'     => 'user',
        ]);
    }
}
