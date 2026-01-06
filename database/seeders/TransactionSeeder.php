<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        Transaction::factory()->createMany([
            ['title'=>'Gaji','type'=>'income','amount'=>7500000,'date'=>now()->startOfMonth()->toDateString()],
            ['title'=>'Makan','type'=>'expense','amount'=>50000,'date'=>now()->toDateString()],
            ['title'=>'Transport','type'=>'expense','amount'=>25000,'date'=>now()->toDateString()],
        ]);
        Transaction::factory(20)->create();
    }
}
Transaction::factory()->createMany([
['title'=>'Gaji','type'=>'income','amount'=>7500000,'date'=>now()->startOfMonth()],
['title'=>'Makan','type'=>'expense','amount'=>50000,'date'=>now()],
['title'=>'Transport','type'=>'expense','amount'=>25000,'date'=>now()],
]);

