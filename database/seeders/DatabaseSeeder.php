<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat 1 user contoh
        User::factory()->create([
        'name' => 'Test User',
        'email' => 'test' . uniqid() . '@example.com',
    ]);


        // Tambah transaksi contoh
        Transaction::create([
        'title' => 'Gaji Bulan Ini',
        'type' => 'income',
        'amount' => 100000,
        'date' => '2025-09-08',
        'notes' => 'Pemasukan rutin bulanan',
        ]);
        $this->call([
            TransactionSeeder::class,
        ]);

    }
}

