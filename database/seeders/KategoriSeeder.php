<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['nama_kategori' => 'Bahan Pokok', 'keterangan' => 'Bahan utama untuk operasional dapur.'],
            ['nama_kategori' => 'Lauk', 'keterangan' => 'Bahan lauk dan protein.'],
            ['nama_kategori' => 'Bumbu Dapur', 'keterangan' => 'Bumbu dan pelengkap masakan.'],
            ['nama_kategori' => 'Minuman', 'keterangan' => 'Bahan dan produk minuman.'],
            ['nama_kategori' => 'Perlengkapan', 'keterangan' => 'Perlengkapan pelayanan restoran.'],
            ['nama_kategori' => 'Kebersihan', 'keterangan' => 'Kebutuhan kebersihan harian.'],
            ['nama_kategori' => 'Operasional', 'keterangan' => 'Kebutuhan operasional restoran.'],
        ] as $item) {
            Kategori::updateOrCreate(['nama_kategori' => $item['nama_kategori']], $item);
        }
    }
}
