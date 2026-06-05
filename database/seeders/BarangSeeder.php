<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Bahan Pokok', 'BRG-001', 'Beras', 'kg', 10, 'Gudang Kering'],
            ['Lauk', 'BRG-002', 'Ayam', 'kg', 5, 'Chiller'],
            ['Lauk', 'BRG-003', 'Telur', 'butir', 30, 'Rak Telur'],
            ['Bahan Pokok', 'BRG-004', 'Minyak Goreng', 'liter', 8, 'Gudang Kering'],
            ['Bumbu Dapur', 'BRG-005', 'Gula', 'kg', 5, 'Rak Bumbu'],
            ['Bumbu Dapur', 'BRG-006', 'Garam', 'kg', 3, 'Rak Bumbu'],
            ['Bumbu Dapur', 'BRG-007', 'Saus', 'botol', 12, 'Rak Bumbu'],
            ['Minuman', 'BRG-008', 'Kopi', 'sachet', 20, 'Bar'],
            ['Operasional', 'BRG-009', 'Gas LPG', 'tabung', 2, 'Area Gas'],
            ['Perlengkapan', 'BRG-010', 'Tisu', 'pack', 10, 'Gudang Service'],
        ];

        foreach ($items as [$kategori, $kode, $nama, $satuan, $min, $lokasi]) {
            Barang::updateOrCreate(
                ['kode_barang' => $kode],
                [
                    'kategori_id' => Kategori::where('nama_kategori', $kategori)->value('id'),
                    'nama_barang' => $nama,
                    'satuan' => $satuan,
                    'stok_minimum' => $min,
                    'lokasi_penyimpanan' => $lokasi,
                    'keterangan' => 'Data contoh stok restoran.',
                ]
            );
        }
    }
}
