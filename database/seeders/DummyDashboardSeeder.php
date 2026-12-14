<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Supplier;
use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DummyDashboardSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        Transaction::truncate();
        Item::truncate();
        Supplier::truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        for ($i = 0; $i < 5; $i++) {
            Supplier::create([
                'name' => 'Supplier ' . ($i + 1),
                'phone' => '08' . rand(1000000000, 9999999999),
                'address' => 'Alamat Supplier ' . ($i + 1),
            ]);
        }

        for ($i = 0; $i < 10; $i++) {
            Item::create([
                'category_id' => 1,
                'name' => 'Item ' . ($i + 1),
                'stock' => rand(0, 100),
                'unit' => 'Pcs',
                'price' => rand(10000, 500000),
                'notes' => 'Test item',
            ]);
        }

        $items = Item::all();

        for ($m = 1; $m <= 12; $m++) {
            for ($i = 0; $i < rand(5, 10); $i++) {
                Transaction::create([
                    'item_id' => $items->random()->id,
                    'user_id' => rand(1, 3),
                    'type' => rand(0, 1) ? 'in' : 'out',
                    'quantity' => rand(5, 50),
                    'transaction_date' => '2026-' . str_pad($m, 2, '0', STR_PAD_LEFT) . '-' . str_pad(rand(1, 28), 2, '0', STR_PAD_LEFT),
                    'notes' => 'Test data',
                ]);
            }
        }

        $this->command->info('✓ Dummy dashboard data created successfully!');
    }
}
