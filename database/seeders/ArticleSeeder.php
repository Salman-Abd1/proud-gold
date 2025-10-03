<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Article::create([
            'title' => '5 Tips Memulai Investasi Emas untuk Pemula',
            'content' => "Memulai investasi emas bisa menjadi langkah cerdas untuk masa depan finansial Anda. Emas dikenal sebagai aset safe haven yang nilainya cenderung stabil bahkan saat ekonomi tidak menentu. Berikut adalah lima tips penting bagi Anda yang baru ingin memulai.\n\nPertama, tentukan tujuan investasi Anda. Apakah untuk dana pensiun, pendidikan anak, atau sekadar diversifikasi aset? Tujuan yang jelas akan membantu Anda menentukan strategi. Kedua, pahami berbagai jenis investasi emas, mulai dari emas fisik (batangan atau perhiasan) hingga emas digital atau reksa dana emas. Pilihlah yang paling sesuai dengan profil risiko dan kenyamanan Anda."
        ]);
        Article::create([
            'title' => 'Perbedaan Emas Batangan dan Emas Perhiasan untuk Investasi',
            'content' => "Banyak yang bertanya, lebih baik investasi emas batangan atau perhiasan? Keduanya memiliki kelebihan dan kekurangan masing-masing. Emas batangan memiliki tingkat kemurnian tertinggi (biasanya 24 karat) dan harga jual kembalinya (buyback) lebih tinggi dibandingkan perhiasan. Ini menjadikannya pilihan ideal untuk investasi murni.\n\nDi sisi lain, emas perhiasan memiliki nilai seni dan bisa digunakan sehari-hari. Namun, harga buyback-nya seringkali lebih rendah karena ada potongan biaya pembuatan. Jadi, jika tujuan utama Anda adalah keuntungan investasi, emas batangan adalah pilihan yang lebih superior."
        ]);
    }
}
