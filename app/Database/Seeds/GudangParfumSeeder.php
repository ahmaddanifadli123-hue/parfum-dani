<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GudangParfumSeeder extends Seeder
{
    public function run()
    {
        // 1. Memasukkan Akun Admin Utama
        $adminData = [
            'username' => 'admin',
            'password' => 'admin', // Menggunakan teks polos agar cocok dengan logic Auth::login
            'role'     => 'admin'
        ];
        
        // Memastikan tidak duplikat jika seeder dijalankan ulang
        $this->db->table('users')->ignore()->insert($adminData);

        // 2. Memasukkan Data Parfum Sampel (Tema Hitam/Premium untuk Dashboard)
        $productSamples = [
            [
                'nama_produk' => 'Bleu de Chanel Nocturne',
                'deskripsi'   => 'Aroma woody aromatic premium yang pekat dipadukan dengan kesegaran citrus murni. Memberikan kesan maskulin yang misterius dan karismatik.',
                'harga'       => 1850000,
                'stok'        => 15,
                'gambar'      => 'default.jpg'
            ],
            [
                'nama_produk' => 'Sauvage Elixir Black Edition',
                'deskripsi'   => 'Esensi wewangian rempah-rempah yang hangat dan elegan, dikemas dalam botol hitam pekat yang mewah. Sangat tahan lama untuk menghadiri acara malam.',
                'harga'       => 2100000,
                'stok'        => 8,
                'gambar'      => 'default.jpg'
            ],
            [
                'nama_produk' => 'Tom Ford Noir Extreme',
                'deskripsi'   => 'Kombinasi amber, vanila, dan woody yang manis namun tetap berwibawa. Ditujukan untuk pria maupun wanita yang menyukai aroma bold nan eksklusif.',
                'harga'       => 2450000,
                'stok'        => 5,
                'gambar'      => 'default.jpg'
            ]
        ];

        // Menyisipkan data sampel produk secara massal
        $this->db->table('products')->insertBatch($productSamples);
    }
}