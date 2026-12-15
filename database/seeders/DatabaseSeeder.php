<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (['admin', 'petugas', 'anggota'] as $role) {
            \App\Models\User::forceCreate([
                'name' => ucfirst($role), 'username' => $role,
                'role' => $role, 'password' => 'rahasia123',
            ]);
        }
        foreach (['Pelajaran', 'Fiksi', 'Sains', 'Budaya Toraja'] as $nama) {
            \App\Models\Category::create(['nama' => $nama]);
        }
    }
    
}
