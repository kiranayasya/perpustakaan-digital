<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode_buku' => 'BK-001', 'judul' => 'Home Sweet Loan',               'penulis' => 'Almira Bastari',    'tahun_terbit' => 2022, 'stok' => 8,  'slug' => 'home-sweet-loan'],
            ['kode_buku' => 'BK-002', 'judul' => 'Cantik Itu Luka',               'penulis' => 'Eka Kurniawan',     'tahun_terbit' => 2002, 'stok' => 5,  'slug' => 'cantik-itu-luka'],
            ['kode_buku' => 'BK-003', 'judul' => 'Gadis Kretek',                  'penulis' => 'Ratih Kumala',      'tahun_terbit' => 2012, 'stok' => 6,  'slug' => 'gadis-kretek'],
            ['kode_buku' => 'BK-004', 'judul' => 'Atomic Habits',                 'penulis' => 'James Clear',       'tahun_terbit' => 2018, 'stok' => 10, 'slug' => 'atomic-habits'],
            ['kode_buku' => 'BK-005', 'judul' => "The Alpha Girl's Guide",        'penulis' => 'Henry Manampiring', 'tahun_terbit' => 2015, 'stok' => 3,  'slug' => 'the-alpha-girls-guide'],
            ['kode_buku' => 'BK-006', 'judul' => 'Bandung Menjelang Pagi',        'penulis' => 'Brian Khrisna',     'tahun_terbit' => 2024, 'stok' => 7,  'slug' => 'bandung-menjelang-pagi'],
            ['kode_buku' => 'BK-007', 'judul' => 'Lotus in the Mud',              'penulis' => 'Annelie',           'tahun_terbit' => 2022, 'stok' => 0,  'slug' => 'lotus-in-the-mud'],
            ['kode_buku' => 'BK-008', 'judul' => 'Seporsi Mie Ayam Sebelum Mati', 'penulis' => 'Brian Khrisna',     'tahun_terbit' => 2025, 'stok' => 9,  'slug' => 'seporsi-mie-ayam'],
        ];

        $sumber = database_path('seeders/covers');
        $tujuan = storage_path('app/public/covers');
        File::ensureDirectoryExists($tujuan);

        foreach ($data as $item) {
            $slug = $item['slug'];
            unset($item['slug']);

            // Cari file cover di database/seeders/covers, lalu salin ke storage publik
            $file = glob($sumber . '/' . $slug . '.*');

            if ($file) {
                $nama = basename($file[0]);
                File::copy($file[0], $tujuan . '/' . $nama);
                $item['cover'] = 'covers/' . $nama;
            } else {
                $item['cover'] = null;
            }

            Buku::create($item);
        }
    }
}