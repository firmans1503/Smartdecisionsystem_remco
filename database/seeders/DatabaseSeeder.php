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
        \App\Models\User::create(['name' => 'admin', 'password' => bcrypt('1234567890'), 'role' => 'admin']);
        \App\Models\User::create(['name' => 'jurutimbang', 'password' => bcrypt('1234567890'), 'role' => 'timbangan']);
        \App\Models\User::create(['name' => 'kepalapembelian', 'password' => bcrypt('1234567890'), 'role' => 'pembelian']);
        \App\Models\User::create(['name' => 'pimpinan', 'password' => bcrypt('1234567890'), 'role' => 'pimpinan']);

        $this->call([
            KriteriaSeeder::class,
            TransaksiSeeder::class,
        ]);
    }
}
