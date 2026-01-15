<?php

namespace Database\Seeders;

use App\Models\User; // Model User default Laravel
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role; // Import Role dari Spatie

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Roles (sesuai langkah 4)
        Role::create(['name' => 'operator']); // Untuk input produksi
        Role::create(['name' => 'qc']);       // Untuk validasi dan analisis
        Role::create(['name' => 'supervisor']); // Untuk laporan
        Role::create(['name' => 'admin']);    // Untuk master data

        // 2. Opsional: Buat User Dummy (contoh 10 user random)
        // User::factory(10)->create(); // Uncomment jika ingin 10 user random

        // 3. Opsional: Buat User Contoh dengan Role Tertentu
        // Buat user admin contoh
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'), // Hash password
        ]);
        $admin->assignRole('admin'); // Assign role admin

        // Buat user operator contoh
        $operator = User::factory()->create([
            'name' => 'Operator User',
            'email' => 'operator@example.com',
            'password' => bcrypt('password'),
        ]);
        $operator->assignRole('operator'); // Assign role operator

        // Lakukan hal serupa untuk qc dan supervisor jika perlu
    }
}