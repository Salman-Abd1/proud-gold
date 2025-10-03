<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        Testimonial::create([
            'name' => 'Budi Santoso',
            'content' => 'Pelayanan sangat memuaskan dan harga emasnya kompetitif. Sangat direkomendasikan!',
            'is_approved' => true,
        ]);

        Testimonial::create([
            'name' => 'Citra Lestari',
            'content' => 'Proses pembelian mudah dan cepat. Emasnya juga asli dan bersertifikat. Terima kasih Proud Gold.',
            'is_approved' => true,
        ]);
    }
}
