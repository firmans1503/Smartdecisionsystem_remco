<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class September2025TransactionSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['nama' => 'edwin aldrin', 'asal_daerah' => 'lampung', 'base_tonase' => 8.401],
            ['nama' => 'sudarli', 'asal_daerah' => 'prabumulih', 'base_tonase' => 7.041],
            ['nama' => 'm heldi', 'asal_daerah' => 'prabumulih', 'base_tonase' => 4.949],
            ['nama' => 'indra gunawan', 'asal_daerah' => 'oki', 'base_tonase' => 1.307],
            ['nama' => 'alamsyah', 'asal_daerah' => 'prabumulih', 'base_tonase' => 15.312],
            ['nama' => 'ali surahman', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 29.547],
            ['nama' => 'sohan', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 19.117],
            ['nama' => 'wawan saputra', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 30.275],
            ['nama' => 'karnata', 'asal_daerah' => 'sungai lilin/banyu asin', 'base_tonase' => 19.868],
            ['nama' => 'ahmad kadafi', 'asal_daerah' => 'prabumulih', 'base_tonase' => 10.262],
            ['nama' => 'rico irawan', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 21.82],
            ['nama' => 'andi susanto', 'asal_daerah' => 'prabumulih', 'base_tonase' => 34.102],
            ['nama' => 'syukur abadi', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 44.485],
            ['nama' => 'sira', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 6.715],
            ['nama' => 'mirawati', 'asal_daerah' => 'prabumulih', 'base_tonase' => 14.509],
            ['nama' => 'ganda wijaya', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 24.324],
            ['nama' => 'nasution', 'asal_daerah' => 'oki', 'base_tonase' => 23.79],
            ['nama' => 'samsul bahri', 'asal_daerah' => 'batu raja', 'base_tonase' => 31.393],
            ['nama' => 'mulyadi', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 5.085],
            ['nama' => 'ridwan', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 62.922],
            ['nama' => 'robin saleh', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 38.348],
            ['nama' => 'tito sumarsono', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 25.246],
            ['nama' => 'sahbani', 'asal_daerah' => 'sekayu/MUBA', 'base_tonase' => 22.166],
            ['nama' => 'madi', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 8.444],
            ['nama' => 'rigen', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 27.966],
            ['nama' => 'suhardi', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 20.059],
            ['nama' => 'daprujul', 'asal_daerah' => 'prabumulih', 'base_tonase' => 9.3],
            ['nama' => 'nuroni', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 4.35],
            ['nama' => 'lang hai', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 4.551],
            ['nama' => 'mustar', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 44.387],
            ['nama' => 'sopian h', 'asal_daerah' => 'pematang/oki', 'base_tonase' => 43.227],
            ['nama' => 'iskandar', 'asal_daerah' => 'oki', 'base_tonase' => 30.12],
            ['nama' => 'kliwon', 'asal_daerah' => 'prabumulih', 'base_tonase' => 9.5],
            ['nama' => 'sarpan', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 19.962],
            ['nama' => 'muti atun', 'asal_daerah' => 'pematang/oki', 'base_tonase' => 14.981],
            ['nama' => 'darminsu', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 41.297],
            ['nama' => 'samudi', 'asal_daerah' => 'prabumulih', 'base_tonase' => 15.2],
            ['nama' => 'sulason', 'asal_daerah' => 'prabumulih', 'base_tonase' => 18.5],
            ['nama' => 'ahmad yulianto', 'asal_daerah' => 'prabumulih', 'base_tonase' => 22],
            ['nama' => 'alex sudrajad', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 21.603],
            ['nama' => 'nili', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 12.217],
            ['nama' => 'mutohar', 'asal_daerah' => 'pematang/OKI', 'base_tonase' => 50.174],
            ['nama' => 'rudi hartono', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 38.446],
            ['nama' => 'bunyamin', 'asal_daerah' => 'sekayu/MUBA', 'base_tonase' => 30.5],
            ['nama' => 'sairul', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 8.5],
            ['nama' => 'sudarman', 'asal_daerah' => 'musi rawas', 'base_tonase' => 12.901],
            ['nama' => 'saparudin', 'asal_daerah' => 'pematang/oki', 'base_tonase' => 7.978],
            ['nama' => 'gunadi', 'asal_daerah' => 'musi', 'base_tonase' => 15],
            ['nama' => 'bayu kristian', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 21.794],
            ['nama' => 'afrizal', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 59.446],
            ['nama' => 'okta septa diansah', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 53.846],
            ['nama' => 'hendra wijaya', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 52.963],
            ['nama' => 'pardin', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 11.583],
            ['nama' => 'riyan jaya', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 51.94],
            ['nama' => 'perwoto', 'asal_daerah' => 'musi', 'base_tonase' => 11.603],
            ['nama' => 'lisman M.D', 'asal_daerah' => 'lahat', 'base_tonase' => 18.554],
            ['nama' => 'arjo hanudin', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 50.924],
            ['nama' => 'sumendi', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 49.768],
            ['nama' => 'hardi yusuf', 'asal_daerah' => 'prabumulih', 'base_tonase' => 8.933],
            ['nama' => 'arafik', 'asal_daerah' => 'OKU', 'base_tonase' => 7.762],
            ['nama' => 'ilendra', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 15.191],
            ['nama' => 'septa nugroho', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 11.217],
            ['nama' => 'triono', 'asal_daerah' => 'pematang/oki', 'base_tonase' => 29.866],
            ['nama' => 'heri irawan', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 14.561],
            ['nama' => 'sudirsep', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 22.172],
            ['nama' => 'm riadi', 'asal_daerah' => 'prabumulih', 'base_tonase' => 11.045],
            ['nama' => 'desi irawan', 'asal_daerah' => 'lahat', 'base_tonase' => 14.187],
            ['nama' => 'andrianto', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 8.705],
            ['nama' => 'buhari', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 13.856],
            ['nama' => 'anang hartono', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 10.793],
            ['nama' => 'jhon yansah', 'asal_daerah' => 'prabumulih', 'base_tonase' => 7.216],
            ['nama' => 'sandi prima', 'asal_daerah' => 'batu raja', 'base_tonase' => 6.364],
            ['nama' => 'sarmidik', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 12.870],
            ['nama' => 'muhamad roni', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 12.478],
            ['nama' => 'aspawi', 'asal_daerah' => 'prabumulih', 'base_tonase' => 10.758],
            ['nama' => 'ratu oktaviano', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 12.478],
            ['nama' => 'novitri pasya', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 12.182],
            ['nama' => 'bambang', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 20.813],
            ['nama' => 'darwi', 'asal_daerah' => 'prabumulih', 'base_tonase' => 14.225],
            ['nama' => 'agus hariyanto', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 12.150],
            ['nama' => 'july antoni', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 20.392],
            ['nama' => 'Hendri', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 11.831],
            ['nama' => 'ali martopo', 'asal_daerah' => 'prabumulih', 'base_tonase' => 13.797],
            ['nama' => 'guritno', 'asal_daerah' => 'belitang/okut', 'base_tonase' => 4.157],
            ['nama' => 'gali supriadi', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 19.530],
            ['nama' => 'mustopa kamal', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 26.942],
            ['nama' => 'Bai Haki', 'asal_daerah' => 'batu raja', 'base_tonase' => 6.705],
            ['nama' => 'suanto', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 26.942],
            ['nama' => 'abdul rohman', 'asal_daerah' => 'pematang/oki', 'base_tonase' => 10.910],
            ['nama' => 'yayan oktavian', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 9.486],
            ['nama' => 'agus haryanto', 'asal_daerah' => 'lahat', 'base_tonase' => 26.643],
            ['nama' => 'indra suhendra', 'asal_daerah' => 'lahat', 'base_tonase' => 10.334],
            ['nama' => 'sulid', 'asal_daerah' => 'lampung', 'base_tonase' => 9.106],
            ['nama' => 'H kosim', 'asal_daerah' => 'Ogan Ilir', 'base_tonase' => 2.563],
            ['nama' => 'ande faisal', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 26.480],
            ['nama' => 'hendra', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 26.320],
            ['nama' => 'abdul karim', 'asal_daerah' => 'OKU', 'base_tonase' => 7.784],
            ['nama' => 'suwaryo', 'asal_daerah' => 'bengkulu', 'base_tonase' => 26.225],
            ['nama' => 'izon', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 18.167],
            ['nama' => 'doraspin', 'asal_daerah' => 'pendopo', 'base_tonase' => 7.704],
            ['nama' => 'budi sentoso', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 9.070],
            ['nama' => 'sucipto', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 26.163],
            ['nama' => 'wayan merta', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 7.352],
            ['nama' => 'dedi irawan', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 18.946],
            ['nama' => 'rahman hidayat', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 18.027],
            ['nama' => 'meidiono', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 24.872],
            ['nama' => 'sriyono', 'asal_daerah' => 'musi', 'base_tonase' => 5.273],
            ['nama' => 'edi iswanto', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 12.182],
            ['nama' => 'sarno', 'asal_daerah' => 'bengkulu', 'base_tonase' => 17.852],
            ['nama' => 'panata rizandi', 'asal_daerah' => 'prabumulih', 'base_tonase' => 11.033],
            ['nama' => 'slamet rianto', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 17.479],
            ['nama' => 'Mardi', 'asal_daerah' => 'OKI', 'base_tonase' => 22.826],
            ['nama' => 'Mustar B', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 16.319],
            ['nama' => 'h abdul ham', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 4.720],
            ['nama' => 'Endang Jaya', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 5.337],
            ['nama' => 'sumardi nata', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 15.915],
            ['nama' => 'ishak', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 6.906],
            ['nama' => 'sarudi nopianto', 'asal_daerah' => 'pematang/oki', 'base_tonase' => 6.896],
            ['nama' => 'Aidi', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 6.632],
            ['nama' => 'asep restuh', 'asal_daerah' => 's.keruh/oki', 'base_tonase' => 5.700],
            ['nama' => 'abdulah sukri', 'asal_daerah' => 'prabumulih', 'base_tonase' => 5.660],
            ['nama' => 'm riki', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 5.303],
            ['nama' => 'sutarman', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 5.194],
            ['nama' => 'm kosasi', 'asal_daerah' => 's keruh/oki', 'base_tonase' => 4.754],
            ['nama' => 'imron', 'asal_daerah' => 'OKU', 'base_tonase' => 4.486],
            ['nama' => 'super', 'asal_daerah' => 'sungai kerah/oki', 'base_tonase' => 3.380],
        ];

        // Ensure users exist
        $user = DB::table('users')->first();
        $userId = $user ? $user->id : null;

        // Insert unique pemasok (case insensitive check based on typical usage, but here just use lower to avoid duplicates if possible)
        foreach ($data as $item) {
            $pemasok = DB::table('pemasok')->whereRaw('LOWER(nama) = ?', [strtolower($item['nama'])])->first();
            if (!$pemasok) {
                DB::table('pemasok')->insert([
                    'nama' => ucwords($item['nama']),
                    'asal_daerah' => ucwords($item['asal_daerah']),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $sundays = [7, 14, 21, 28];

        for ($day = 1; $day <= 30; $day++) {
            if (in_array($day, $sundays)) {
                continue;
            }

            $date = Carbon::create(2025, 9, $day);
            $numTransactions = rand(6, 12);

            for ($i = 0; $i < $numTransactions; $i++) {
                $randomData = $data[array_rand($data)];
                $pemasok = DB::table('pemasok')->whereRaw('LOWER(nama) = ?', [strtolower($randomData['nama'])])->first();

                // Use the exact base tonase to be consistent with the data shown
                $base = $randomData['base_tonase'];
                $tonase = $base;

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
