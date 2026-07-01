<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ImageTransactionSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['nama' => 'Lang Hai', 'asal_daerah' => 'Cengal/OKI', 'base_tonase' => 8.562],
            ['nama' => 'Nasution', 'asal_daerah' => 'Muara Dua/OKU', 'base_tonase' => 10.792],
            ['nama' => 'Hasan', 'asal_daerah' => 'Sungai Keruh/OKI', 'base_tonase' => 42.390],
            ['nama' => 'Doraspin', 'asal_daerah' => 'S Keruh/OKI', 'base_tonase' => 41.310],
            ['nama' => 'Budi Haryono', 'asal_daerah' => 'Belitang/OKUT', 'base_tonase' => 41.105],
            ['nama' => 'Dopit Oktandi', 'asal_daerah' => 'Pendopo/Pali', 'base_tonase' => 13.374],
            ['nama' => 'Darminto Sari', 'asal_daerah' => 'Betung/Banyu Asin', 'base_tonase' => 37.408],
            ['nama' => 'Buhari', 'asal_daerah' => 'Bengkulu', 'base_tonase' => 13.666],
            ['nama' => 'Sudarman', 'asal_daerah' => 'Musi Rawas', 'base_tonase' => 11.430],
            ['nama' => 'Efri H.A', 'asal_daerah' => 'Sekayu/MUBA', 'base_tonase' => 43.786],
            ['nama' => 'Udin', 'asal_daerah' => 'Pendopo/Pali', 'base_tonase' => 24.276],
            ['nama' => 'Agung Widodo', 'asal_daerah' => 'Pendopo/Pali', 'base_tonase' => 65.802],
            ['nama' => 'Deky Haryanto', 'asal_daerah' => 'Pendopo/Pali', 'base_tonase' => 19.823],
            ['nama' => 'Wahyudi', 'asal_daerah' => 'Betung/Banyu Asin', 'base_tonase' => 62.333],
            ['nama' => 'Agus Sitio', 'asal_daerah' => 'Pematang/OKI', 'base_tonase' => 29.988],
            ['nama' => 'Gunadi', 'asal_daerah' => 'Musi', 'base_tonase' => 5.498],
            ['nama' => 'Bayu Kristian', 'asal_daerah' => 'Sekayu/MUBA', 'base_tonase' => 18.992],
            ['nama' => 'Ana Jemi', 'asal_daerah' => 'Sekayu/MUBA', 'base_tonase' => 55.488],
            ['nama' => 'Sakdi', 'asal_daerah' => 'Betung/Banyu Asin', 'base_tonase' => 53.357],
            ['nama' => 'Okta Sapta Dia', 'asal_daerah' => 'Bengkulu', 'base_tonase' => 25.578],
            ['nama' => 'Rismin', 'asal_daerah' => 'Prabumulih', 'base_tonase' => 17.438],
            ['nama' => 'Pardin', 'asal_daerah' => 'Pendopo/Pali', 'base_tonase' => 12.955],
            ['nama' => 'Perwoto', 'asal_daerah' => 'Musi', 'base_tonase' => 15.452],
            ['nama' => 'Yossar', 'asal_daerah' => 'Bengkulu', 'base_tonase' => 50.811],
            ['nama' => 'Indra Irawan', 'asal_daerah' => 'Sekayu/MUBA', 'base_tonase' => 23.388],
            ['nama' => 'Mustopa Kamal', 'asal_daerah' => 'Sungai Keruh/OKI', 'base_tonase' => 50.574],
            ['nama' => 'Usman', 'asal_daerah' => 'Betung/Banyu Asin', 'base_tonase' => 5.121],
            ['nama' => 'Solikin', 'asal_daerah' => 'Belitang/OKUT', 'base_tonase' => 49.040],
            ['nama' => 'Andika Riansya', 'asal_daerah' => 'Lahat', 'base_tonase' => 8.747],
            ['nama' => 'Herman Subadi', 'asal_daerah' => 'Prabumulih', 'base_tonase' => 5.280],
            ['nama' => 'Suud', 'asal_daerah' => 'Lampung', 'base_tonase' => 14.795],
            ['nama' => 'Ahmad Kadafi', 'asal_daerah' => 'Prabumulih', 'base_tonase' => 12.011],
            ['nama' => 'M. Heldi', 'asal_daerah' => 'Prabumulih', 'base_tonase' => 14.762],
            ['nama' => 'Marwadi', 'asal_daerah' => 'Oki', 'base_tonase' => 7.559],
            ['nama' => 'Indra Gunawan', 'asal_daerah' => 'Oki', 'base_tonase' => 9.011],
            ['nama' => 'Sudarli', 'asal_daerah' => 'Prabumulih', 'base_tonase' => 7.280],
            ['nama' => 'Alamsyah', 'asal_daerah' => 'Prabumulih', 'base_tonase' => 12.537],
            ['nama' => 'Debi Pance Put', 'asal_daerah' => 'Bengkulu', 'base_tonase' => 12.490],
            ['nama' => 'Jemi Roberson', 'asal_daerah' => 'Pematang/Oki', 'base_tonase' => 10.366],
            ['nama' => 'Sira', 'asal_daerah' => 'Cengal/Oki', 'base_tonase' => 10.665],
            ['nama' => 'Mulyadi', 'asal_daerah' => 'Betung/Banyu Asin', 'base_tonase' => 23.069],
            ['nama' => 'Antoni', 'asal_daerah' => 'Pendopo/Pali', 'base_tonase' => 36.399],
            ['nama' => 'Andri Pahlevi', 'asal_daerah' => 'Oku', 'base_tonase' => 10.941],
            ['nama' => 'Imam Habib', 'asal_daerah' => 'Pematang/Oki', 'base_tonase' => 28.555],
            ['nama' => 'Ali Surahman', 'asal_daerah' => 'Betung/Banyu Asin', 'base_tonase' => 22.266],
            ['nama' => 'Idil Fitri', 'asal_daerah' => 'Prabumulih', 'base_tonase' => 8.966],
            ['nama' => 'Karnata', 'asal_daerah' => 'Sungai Lilin/Banyu Asin', 'base_tonase' => 8.303],
            ['nama' => 'Andi Susanto', 'asal_daerah' => 'Prabumulih', 'base_tonase' => 9.751],
            ['nama' => 'Riko', 'asal_daerah' => 'Sekayu/Muba', 'base_tonase' => 29.820],
            ['nama' => 'Aslah', 'asal_daerah' => 'Sekayu/Muba', 'base_tonase' => 53.221],
            ['nama' => 'Ganda Wijaya', 'asal_daerah' => 'Sekayu/Muba', 'base_tonase' => 23.412],
            ['nama' => 'Samsul Bahri', 'asal_daerah' => 'Batu Raja', 'base_tonase' => 11.122],
            ['nama' => 'Rico Irawan', 'asal_daerah' => 'Betung/Banyu Asin', 'base_tonase' => 57.339],
            ['nama' => 'Iin Hermanto', 'asal_daerah' => 'Sekayu/Muba', 'base_tonase' => 36.024],
            ['nama' => 'Purwantoro', 'asal_daerah' => 'Betung/Banyu Asin', 'base_tonase' => 25.945],
            ['nama' => 'Al Fikri', 'asal_daerah' => 'Betung/Banyu Asin', 'base_tonase' => 7.008],
            ['nama' => 'M Sholikin', 'asal_daerah' => 'Cengal/OKI', 'base_tonase' => 5.615],
            ['nama' => 'Rizal', 'asal_daerah' => 'Sekayu/MUBA', 'base_tonase' => 48.675],
            ['nama' => 'Tito Sumarsono', 'asal_daerah' => 'Bengkulu', 'base_tonase' => 27.917],
            ['nama' => 'Aman Sari', 'asal_daerah' => 'Pendopo/Pali', 'base_tonase' => 52.219],
            ['nama' => 'Eko Prastowo', 'asal_daerah' => 'Pendopo/Pali', 'base_tonase' => 41.942],
            ['nama' => 'Yasak', 'asal_daerah' => 'Sekayu/MUBA', 'base_tonase' => 28.931],
            ['nama' => 'Aen Tarmizi', 'asal_daerah' => 'Sekayu/MUBA', 'base_tonase' => 12.391],
            ['nama' => 'Zainudin', 'asal_daerah' => 'Pendopo/Pali', 'base_tonase' => 53.472],
            ['nama' => 'Fajar Ayendra', 'asal_daerah' => 'Pendopo/Pali', 'base_tonase' => 51.242],
            ['nama' => 'Usep Hartoyo', 'asal_daerah' => 'Pendopo/Pali', 'base_tonase' => 90.737],
            ['nama' => 'Mulkan Habibi', 'asal_daerah' => 'Pematang/OKI', 'base_tonase' => 52.387],
            ['nama' => 'Jon Kenedi', 'asal_daerah' => 'Sekayu/MUBA', 'base_tonase' => 29.620],
            ['nama' => 'Sahbani', 'asal_daerah' => 'Sekayu/MUBA', 'base_tonase' => 40.069],
            ['nama' => 'Rusli', 'asal_daerah' => 'Betung/Banyu Asin', 'base_tonase' => 87.588],
            ['nama' => 'Azizul Hakim', 'asal_daerah' => 'Pendopo/Pali', 'base_tonase' => 48.902],
            ['nama' => 'Abuzar', 'asal_daerah' => 'Sekayu/MUBA', 'base_tonase' => 36.640],
            ['nama' => 'Daprujul', 'asal_daerah' => 'Prabumulih', 'base_tonase' => 11.758],
            ['nama' => 'Iskandar', 'asal_daerah' => 'OKI', 'base_tonase' => 9.537],
            ['nama' => 'Purwadi', 'asal_daerah' => 'Batu Raja/OKU', 'base_tonase' => 12.220],
            ['nama' => 'Zulkifli', 'asal_daerah' => 'Pendopo/Pali', 'base_tonase' => 39.093],
            ['nama' => 'Darwis', 'asal_daerah' => 'Sekayu/MUBA', 'base_tonase' => 5.909],
            ['nama' => 'Darwinsyah', 'asal_daerah' => 'Sekayu/MUBA', 'base_tonase' => 58.082],
        ];

        // Ensure users exist
        $user = DB::table('users')->first();
        $userId = $user ? $user->id : null;

        // Insert unique pemasok
        foreach ($data as $item) {
            $pemasok = DB::table('pemasok')->where('nama', $item['nama'])->first();
            if (!$pemasok) {
                DB::table('pemasok')->insert([
                    'nama' => $item['nama'],
                    'asal_daerah' => $item['asal_daerah'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $sundays = [5, 12, 19, 26];

        for ($day = 1; $day <= 31; $day++) {
            if (in_array($day, $sundays)) {
                continue;
            }

            $date = Carbon::create(2025, 10, $day);
            $numTransactions = rand(6, 12);

            for ($i = 0; $i < $numTransactions; $i++) {
                $randomData = $data[array_rand($data)];
                $pemasok = DB::table('pemasok')->where('nama', $randomData['nama'])->first();

                // Generate exact or slight variation
                $base = $randomData['base_tonase'];
                $tonase = $base; // Let's use the exact tonase shown in image as much as possible, or slightly varied

                DB::table('transaksi')->insert([
                    'tanggal' => $date->format('Y-m-d'),
                    'pemasok_id' => $pemasok->id,
                    'jenis' => rand(0, 1) ? 'Kering' : 'Basah',
                    'jumlah' => $tonase,
                    'potongan' => rand(0, 3) == 0 ? rand(1, 5) : 0, 
                    'user_id' => $userId, 
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
