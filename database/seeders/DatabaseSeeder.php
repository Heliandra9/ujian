<?php

namespace Database\Seeders;

use App\Models\Barang;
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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Barang::create([
            'kode_barang' => 'Brg-001',
            'nama_barang' => 'example barang',
            'harga_barang' => '1000',
        ]);

        Barang::create([
            'kode_barang' => 'Brg-002',
            'nama_barang' => 'example barang',
            'harga_barang' => '1000',
        ]);

        Barang::create([
            'kode_barang' => 'Brg-003',
            'nama_barang' => 'example barang',
            'harga_barang' => '1000',
        ]);

        Barang::create([
            'kode_barang' => 'Brg-004',
            'nama_barang' => 'example barang',
            'harga_barang' => '1000',
        ]);

        Barang::create([
            'kode_barang' => 'Brg-005',
            'nama_barang' => 'example barang',
            'harga_barang' => '1000',
        ]);

        Barang::create([
            'kode_barang' => 'Brg-006',
            'nama_barang' => 'example barang',
            'harga_barang' => '1000',
        ]);

        Barang::create([
            'kode_barang' => 'Brg-007',
            'nama_barang' => 'example barang',
            'harga_barang' => '1000',
        ]);

        Barang::create([
            'kode_barang' => 'Brg-008',
            'nama_barang' => 'example barang',
            'harga_barang' => '1000',
        ]);

        Barang::create([
            'kode_barang' => 'Brg-009',
            'nama_barang' => 'example barang',
            'harga_barang' => '1000',
        ]);

        Barang::create([
            'kode_barang' => 'Brg-010',
            'nama_barang' => 'example barang',
            'harga_barang' => '1000',
        ]);

        
    }
}
