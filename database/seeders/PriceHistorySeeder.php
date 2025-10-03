<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PriceHistory;
use Carbon\Carbon;

class PriceHistorySeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 30; $i >= 0; $i--) {
            PriceHistory::create([
                'product_id' => 1, // Untuk Emas 1 Gram
                'price' => 1350000 - (rand(-5, 5) * 10000),
                'date' => Carbon::now()->subDays($i)->toDateString(),
            ]);
        }
    }
}
