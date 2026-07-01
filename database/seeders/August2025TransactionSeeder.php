<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class August2025TransactionSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['nama' => 'edwin aldrin', 'asal_daerah' => 'lampung', 'base_tonase' => 12.248],
            ['nama' => 'kliwon', 'asal_daerah' => 'prabumulih', 'base_tonase' => 3.579],
            ['nama' => 'fizon', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 49.697],
            ['nama' => 'andi saputra', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 10.307],
            ['nama' => 'yaumil ahiri', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 14.756],
            ['nama' => 'anjaya saputra', 'asal_daerah' => 'prabumulih', 'base_tonase' => 12.874],
            ['nama' => 'eko prasetyo', 'asal_daerah' => 'belitang/OKUT', 'base_tonase' => 78.968],
            ['nama' => 'tito sumarsono', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 20.412],
            ['nama' => 'm sholikin', 'asal_daerah' => 'cengal/OKI', 'base_tonase' => 4.818],
            ['nama' => 'andri pahlevi', 'asal_daerah' => 'oku', 'base_tonase' => 21.459],
            ['nama' => 'indra gunawan', 'asal_daerah' => 'oki', 'base_tonase' => 6.110],
            ['nama' => 'dendi saputra', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 32.294],
            ['nama' => 'purwantoro', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 65.074],
            ['nama' => 'zomi', 'asal_daerah' => 'bengkulu', 'base_tonase' => 16.695],
            ['nama' => 'kartiwan', 'asal_daerah' => 'batu raja', 'base_tonase' => 33.776],
            ['nama' => 'Faherudin', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 20.665],
            ['nama' => 'rizal', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 19.492],
            ['nama' => 'nazori', 'asal_daerah' => 'sekayu/MUBA', 'base_tonase' => 31.399],
            ['nama' => 'samudi', 'asal_daerah' => 'prabumulih', 'base_tonase' => 5.384],
            ['nama' => 'madi', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 7.629],
            ['nama' => 'muti atun', 'asal_daerah' => 'pematang/oki', 'base_tonase' => 21.373],
            ['nama' => 'riska arisandi', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 22.261],
            ['nama' => 'sarmidik', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 71.474],
            ['nama' => 'budiman', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 47.271],
            ['nama' => 'budi haryono', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 33.733],
            ['nama' => 'syukur abadi', 'asal_daerah' => 'sekayu/MUBA', 'base_tonase' => 34.813],
            ['nama' => 'sudarli', 'asal_daerah' => 'prabumulih', 'base_tonase' => 12.241],
            ['nama' => 'jurianto', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 52.510],
            ['nama' => 'eed saputra', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 21.623],
            ['nama' => 'ahmad solikin', 'asal_daerah' => 'pematang/oki', 'base_tonase' => 7.939],
            ['nama' => 'muhamad riadi', 'asal_daerah' => 'prabumulih', 'base_tonase' => 12.062],
            ['nama' => 'illazi', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 8.216],
            ['nama' => 'mustibli', 'asal_daerah' => 'pematang/oki', 'base_tonase' => 68.861],
            ['nama' => 'fredi kosra', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 20.780],
            ['nama' => 'hendi sapta saputra', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 44.637],
            ['nama' => 'sudarman', 'asal_daerah' => 'musi rawas', 'base_tonase' => 2.924],
            ['nama' => 'eko prastowo', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 30.692],
            ['nama' => 'darwis', 'asal_daerah' => 'bengkulu', 'base_tonase' => 31.407],
            ['nama' => 'pajar', 'asal_daerah' => 'bengkulu', 'base_tonase' => 36.218],
            ['nama' => 'letra', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 23.993],
            ['nama' => 'bambang', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 20.736],
            ['nama' => 'napolion', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 29.784],
            ['nama' => 'suhardi', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 24.331],
            ['nama' => 'm nuza', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 20.501],
            ['nama' => 'faisal', 'asal_daerah' => 'oki', 'base_tonase' => 9.995],
            ['nama' => 'andi susanto', 'asal_daerah' => 'prabumulih', 'base_tonase' => 11.920],
            ['nama' => 'sih waluyo', 'asal_daerah' => 'pematang/oki', 'base_tonase' => 40.069],
            ['nama' => 'endi suli', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 29.271],
            ['nama' => 'ismail h.d', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 19.101],
            ['nama' => 'bunyani', 'asal_daerah' => 'prabumulih', 'base_tonase' => 9.621],
            ['nama' => 'yasak', 'asal_daerah' => 'sekayu/MUBA', 'base_tonase' => 30.710],
            ['nama' => 'deky haryanto', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 43.019],
            ['nama' => 'alamsyah', 'asal_daerah' => 'prabumulih', 'base_tonase' => 11.953],
            ['nama' => 'surani', 'asal_daerah' => 'prabumulih', 'base_tonase' => 18.479],
            ['nama' => 'debi pance putra', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 42.154],
            ['nama' => 'majarudin', 'asal_daerah' => 'lahat', 'base_tonase' => 18.195],
            ['nama' => 'agus sitio', 'asal_daerah' => 'pematang/oki', 'base_tonase' => 31.922],
            ['nama' => 'sarudi nopianto', 'asal_daerah' => 'sekayu/MUBA', 'base_tonase' => 93.707],
            ['nama' => 'aspawi', 'asal_daerah' => 'prabumulih', 'base_tonase' => 10.716],
            ['nama' => 'sira', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 11.614],
            ['nama' => 'mutohar', 'asal_daerah' => 'sembokor/banyuasin', 'base_tonase' => 3.703],
            ['nama' => 'gunadi', 'asal_daerah' => 'musi', 'base_tonase' => 11.290],
            ['nama' => 'aen tarmizi', 'asal_daerah' => 'sekayu/MUBA', 'base_tonase' => 46.291],
            ['nama' => 'evi yudi', 'asal_daerah' => 'prabumulih', 'base_tonase' => 6.646],
            ['nama' => 'suryanto', 'asal_daerah' => 'lahat', 'base_tonase' => 28.115],
            ['nama' => 'yossar', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 38.693],
            ['nama' => 'ali martopo', 'asal_daerah' => 'prabumulih', 'base_tonase' => 14.058],
            ['nama' => 'fajar ayendra', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 39.920],
            ['nama' => 'kurnia rh', 'asal_daerah' => 'bengkulu', 'base_tonase' => 40.494],
            ['nama' => 'abuzar', 'asal_daerah' => 'sekayu/MUBA', 'base_tonase' => 17.151],
            ['nama' => 'munja enuri', 'asal_daerah' => 'belitang/okut', 'base_tonase' => 18.749],
            ['nama' => 'sarnubi', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 17.276],
            ['nama' => 'pringki', 'asal_daerah' => 'prabumulih', 'base_tonase' => 57.279],
            ['nama' => 'edi hermansyah', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 40.151],
            ['nama' => 'iswadi idris', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 26.553],
            ['nama' => 'iskandar', 'asal_daerah' => 'oki', 'base_tonase' => 8.279],
            ['nama' => 'endang jaya', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 10.914],
            ['nama' => 'nili', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 6.114],
            ['nama' => 'hermanto', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 56.854],
            ['nama' => 'mirawati', 'asal_daerah' => 'prabumulih', 'base_tonase' => 7.006],
            ['nama' => 'figur kurniawan', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 19.330],
            ['nama' => 'batara', 'asal_daerah' => 'prabumulih', 'base_tonase' => 8.279],
            ['nama' => 'meidi sucipto', 'asal_daerah' => 'oku', 'base_tonase' => 15.740],
            ['nama' => 'aslah', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 54.706],
            ['nama' => 'cokro aminoto', 'asal_daerah' => 'prabumulih', 'base_tonase' => 8.794],
            ['nama' => 'amat bastian', 'asal_daerah' => 'lahat', 'base_tonase' => 48.631],
            ['nama' => 'adam seri', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 2.957],
            ['nama' => 'suharman', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 25.906],
            ['nama' => 'a rojudin', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 53.682],
            ['nama' => 'ganda wijaya', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 25.158],
            ['nama' => 'nasution', 'asal_daerah' => 'oki', 'base_tonase' => 15.262],
            ['nama' => 'Umardin', 'asal_daerah' => 'prabumulih', 'base_tonase' => 42.174],
            ['nama' => 'iwan', 'asal_daerah' => 'musi', 'base_tonase' => 5.026],
            ['nama' => 'sarno', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 22.032],
            ['nama' => 'kusdianto', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 25.237],
            ['nama' => 'azmi yadi', 'asal_daerah' => 'oku', 'base_tonase' => 9.139],
            ['nama' => 'ande supriadi', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 37.022],
            ['nama' => 'perwoto', 'asal_daerah' => 'musi', 'base_tonase' => 0.874],
            ['nama' => 'edwin darman', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 37.022],
            ['nama' => 'samsul bahri', 'asal_daerah' => 'batu raja', 'base_tonase' => 12.027],
            ['nama' => 'purwadi', 'asal_daerah' => 'belitang/okut', 'base_tonase' => 25.068],
            ['nama' => 'muhamdan', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 13.886],
            ['nama' => 'joni riadi', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 24.803],
            ['nama' => 'enka', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 12.747],
            ['nama' => 'iwan palas', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 12.235],
            ['nama' => 'sriyono', 'asal_daerah' => 'musi', 'base_tonase' => 2.778],
            ['nama' => 'khoirudinsyah', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 13.132],
            ['nama' => 'sohan', 'asal_daerah' => 'sekayu/MUBA', 'base_tonase' => 24.971],
            ['nama' => 'harsono', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 36.385],
            ['nama' => 'mulyadi', 'asal_daerah' => 'betung/banyu asin', 'base_tonase' => 4.903],
            ['nama' => 'rusli', 'asal_daerah' => 'oki', 'base_tonase' => 12.178],
            ['nama' => 'gunawan', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 24.070],
            ['nama' => 'm imam taufik y', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 5.058],
            ['nama' => 'karni', 'asal_daerah' => 'lahat', 'base_tonase' => 15.411],
            ['nama' => 'Ridwan', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 17.680],
            ['nama' => 'karnata', 'asal_daerah' => 'sungai lilin/banyu asin', 'base_tonase' => 7.015],
            ['nama' => 'agus haryanto', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 6.245],
        ];

        // Ensure users exist
        $user = DB::table('users')->first();
        $userId = $user ? $user->id : null;

        // Insert unique pemasok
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

        // Sundays in August 2025: 3, 10, 17, 24, 31
        $sundays = [3, 10, 17, 24, 31];

        for ($day = 1; $day <= 31; $day++) {
            if (in_array($day, $sundays)) {
                continue;
            }

            $date = Carbon::create(2025, 8, $day);
            $numTransactions = rand(6, 12);

            for ($i = 0; $i < $numTransactions; $i++) {
                $randomData = $data[array_rand($data)];
                $pemasok = DB::table('pemasok')->whereRaw('LOWER(nama) = ?', [strtolower($randomData['nama'])])->first();

                $tonase = $randomData['base_tonase'];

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
