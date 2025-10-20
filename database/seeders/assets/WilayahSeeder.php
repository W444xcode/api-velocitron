<?php

namespace Database\Seeders\assets;

use Illuminate\{
    Database\Seeder
};
use Illuminate\{
    Support\Facades\DB
};

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        $wilayah = [
            ['code' => 'ACE', 'name' => 'Aceh'],
            ['code' => 'SUMUT', 'name' => 'Sumatera Utara'],
            ['code' => 'SUMBAR', 'name' => 'Sumatera Barat'],
            ['code' => 'RIAU', 'name' => 'Riau'],
            ['code' => 'JAMBI', 'name' => 'Jambi'],
            ['code' => 'SUMSEL', 'name' => 'Sumatera Selatan'],
            ['code' => 'BABEL', 'name' => 'Bangka Belitung'],
            ['code' => 'BENGKULU', 'name' => 'Bengkulu'],
            ['code' => 'LAMPUNG', 'name' => 'Lampung'],
            ['code' => 'KEPRI', 'name' => 'Kepulauan Riau'],
            ['code' => 'DKI', 'name' => 'DKI Jakarta'],
            ['code' => 'JABAR', 'name' => 'Jawa Barat'],
            ['code' => 'JATENG', 'name' => 'Jawa Tengah'],
            ['code' => 'DIY', 'name' => 'DI Yogyakarta'],
            ['code' => 'JATIM', 'name' => 'Jawa Timur'],
            ['code' => 'BANTEN', 'name' => 'Banten'],
            ['code' => 'BALI', 'name' => 'Bali'],
            ['code' => 'NTB', 'name' => 'Nusa Tenggara Barat'],
            ['code' => 'NTT', 'name' => 'Nusa Tenggara Timur'],
            ['code' => 'KALTIM', 'name' => 'Kalimantan Timur'],
            ['code' => 'KALBAR', 'name' => 'Kalimantan Barat'],
            ['code' => 'KALSEL', 'name' => 'Kalimantan Selatan'],
            ['code' => 'KALTENG', 'name' => 'Kalimantan Tengah'],
            ['code' => 'KALTARA', 'name' => 'Kalimantan Utara'],
            ['code' => 'SULUT', 'name' => 'Sulawesi Utara'],
            ['code' => 'SULSEL', 'name' => 'Sulawesi Selatan'],
            ['code' => 'SULTENG', 'name' => 'Sulawesi Tengah'],
            ['code' => 'SULTRA', 'name' => 'Sulawesi Tenggara'],
            ['code' => 'GORONTALO', 'name' => 'Gorontalo'],
            ['code' => 'SULBAR', 'name' => 'Sulawesi Barat'],
            ['code' => 'MALUT', 'name' => 'Maluku Utara'],
            ['code' => 'MALUKU', 'name' => 'Maluku'],
            ['code' => 'PAPUA', 'name' => 'Papua'],
            ['code' => 'PAPBAR', 'name' => 'Papua Barat'],
        ];

        DB::table('regions')->insert($wilayah);
    }
}
