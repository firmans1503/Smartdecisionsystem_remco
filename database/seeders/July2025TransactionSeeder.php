<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class July2025TransactionSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['nama' => 'efri h.a', 'asal_daerah' => 'sekayu/MUBA', 'base_tonase' => 23.829],
            ['nama' => 'july antoni', 'asal_daerah' => 'sekayu/MUBA', 'base_tonase' => 29.065],
            ['nama' => 'indra irawan', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 27.210],
            ['nama' => 'andrian saputra', 'asal_daerah' => 'pematang/OKI', 'base_tonase' => 86.495],
            ['nama' => 'sudarman', 'asal_daerah' => 'musi rawas', 'base_tonase' => 13.655],
            ['nama' => 'darwinsyah', 'asal_daerah' => 'sekayu/MUBA', 'base_tonase' => 17.127],
            ['nama' => 'sahbani', 'asal_daerah' => 'sekayu/MUBA', 'base_tonase' => 26.092],
            ['nama' => 'zomi', 'asal_daerah' => 'bengkulu', 'base_tonase' => 15.386],
            ['nama' => 'm sholikin', 'asal_daerah' => 'cengal/OKI', 'base_tonase' => 13.486],
            ['nama' => 'jon amra', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 11.685],
            ['nama' => 'herman sawirar', 'asal_daerah' => 'sekayu/MUBA', 'base_tonase' => 12.640],
            ['nama' => 'azilul hakim', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 37.165],
            ['nama' => 'alex sudrajad', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 17.761],
            ['nama' => 'yusri makmun', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 57.836],
            ['nama' => 'kliwon', 'asal_daerah' => 'prabumulih', 'base_tonase' => 5.798],
            ['nama' => 'sarno', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 29.924],
            ['nama' => 'rohila', 'asal_daerah' => 'lahat', 'base_tonase' => 13.331],
            ['nama' => 'suwondo', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 5.792],
            ['nama' => 'tito sumarsono', 'asal_daerah' => 'bengkulu', 'base_tonase' => 46.783],
            ['nama' => 'perwoto', 'asal_daerah' => 'musi', 'base_tonase' => 4.506],
            ['nama' => 'anton', 'asal_daerah' => 'betung/banyu a', 'base_tonase' => 10.008],
            ['nama' => 'haryono', 'asal_daerah' => 'bengkulu', 'base_tonase' => 32.914],
            ['nama' => 'zulkifli', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 24.580],
            ['nama' => 'beni yansah', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 59.905],
            ['nama' => 'darmawi', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 32.725],
            ['nama' => 'anjaya saputra', 'asal_daerah' => 'prabumulih', 'base_tonase' => 7.150],
            ['nama' => 'likwanyu', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 27.933],
            ['nama' => 'saripudin', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 11.370],
            ['nama' => 'sudirman', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 11.811],
            ['nama' => 'adam seri', 'asal_daerah' => 'betung/banyu a', 'base_tonase' => 15.525],
            ['nama' => 'firmansyah', 'asal_daerah' => 'pematang/oki', 'base_tonase' => 25.309],
            ['nama' => 'yasak', 'asal_daerah' => 'sekayu/MUBA', 'base_tonase' => 35.151],
            ['nama' => 'nur muhajar', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 30.116],
            ['nama' => 'jon kenedi', 'asal_daerah' => 'sekayu/MUBA', 'base_tonase' => 30.180],
            ['nama' => 'sunaryo', 'asal_daerah' => 'bengkulu', 'base_tonase' => 41.750],
            ['nama' => 'lisman M.D', 'asal_daerah' => 'lahat', 'base_tonase' => 32.916],
            ['nama' => 'darwis', 'asal_daerah' => 'sekayu/MUBA', 'base_tonase' => 20.517],
            ['nama' => 'alexander', 'asal_daerah' => 'sungai keruh/OI', 'base_tonase' => 48.384],
            ['nama' => 'yossar', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 20.712],
            ['nama' => 'rian suratmo', 'asal_daerah' => 'sekayu/MUBA', 'base_tonase' => 15.796],
            ['nama' => 'muti atun', 'asal_daerah' => 'pematang/oki', 'base_tonase' => 8.948],
            ['nama' => 'santoso', 'asal_daerah' => 'prabumulih', 'base_tonase' => 92.743],
            ['nama' => 'andika riansyah', 'asal_daerah' => 'lahat', 'base_tonase' => 21.327],
            ['nama' => 'hardi yusuf', 'asal_daerah' => 'prabumulih', 'base_tonase' => 11.447],
            ['nama' => 'aen tarmizi', 'asal_daerah' => 'sekayu/MUBA', 'base_tonase' => 13.176],
            ['nama' => 'budi pratama', 'asal_daerah' => 'oki', 'base_tonase' => 27.726],
            ['nama' => 'buhari', 'asal_daerah' => 'bengkulu', 'base_tonase' => 9.262],
            ['nama' => 'sarpan', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 22.356],
            ['nama' => 'dopit oktandi', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 26.013],
            ['nama' => 'heri wijaya', 'asal_daerah' => 'bengkulu', 'base_tonase' => 22.850],
            ['nama' => 'mulkan habibi', 'asal_daerah' => 'pematang/oki', 'base_tonase' => 24.960],
            ['nama' => 'aman sari', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 45.973],
            ['nama' => 'selamat', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 58.067],
            ['nama' => 'udin', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 41.719],
            ['nama' => 'mirawati', 'asal_daerah' => 'prabumulih', 'base_tonase' => 11.161],
            ['nama' => 'sira', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 11.452],
            ['nama' => 'muhamad riadi', 'asal_daerah' => 'prabumulih', 'base_tonase' => 12.582],
            ['nama' => 'prinando parisk', 'asal_daerah' => 'prabumulih', 'base_tonase' => 17.772],
            ['nama' => 'andi susanto', 'asal_daerah' => 'prabumulih', 'base_tonase' => 22.785],
            ['nama' => 'Ali Surahman', 'asal_daerah' => 'betung/banyu a', 'base_tonase' => 16.888],
            ['nama' => 'riko', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 13.078],
            ['nama' => 'indra gunawan', 'asal_daerah' => 'oki', 'base_tonase' => 3.421],
            ['nama' => 'antoni', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 11.936],
            ['nama' => 'imam habib', 'asal_daerah' => 'pematang/oki', 'base_tonase' => 5.449],
            ['nama' => 'nasution', 'asal_daerah' => 'oki', 'base_tonase' => 17.525],
            ['nama' => 'iin hermanto', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 32.035],
            ['nama' => 'edwin aldrin', 'asal_daerah' => 'lampung', 'base_tonase' => 15.504],
            ['nama' => 'Ridwan', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 38.621],
            ['nama' => 'karnata', 'asal_daerah' => 'sungai lilin/bany', 'base_tonase' => 13.341],
            ['nama' => 'sudarli', 'asal_daerah' => 'prabumulih', 'base_tonase' => 7.682],
            ['nama' => 'samsul bahri', 'asal_daerah' => 'batu raja', 'base_tonase' => 6.484],
            ['nama' => 'ahmad solikin', 'asal_daerah' => 'pematang/oki', 'base_tonase' => 3.948],
            ['nama' => 'nazilin', 'asal_daerah' => 'prabumulih', 'base_tonase' => 3.044],
            ['nama' => 'ali hasbi', 'asal_daerah' => 'pematang/oki', 'base_tonase' => 4.315],
            ['nama' => 'cik lan', 'asal_daerah' => 'prabumulih', 'base_tonase' => 25.564],
            ['nama' => 'bambang', 'asal_daerah' => 'prabumulih', 'base_tonase' => 10.081],
            ['nama' => 'iwan', 'asal_daerah' => 'musi', 'base_tonase' => 6.623],
            ['nama' => 'habi burahman', 'asal_daerah' => 'pematang/oki', 'base_tonase' => 11.347],
            ['nama' => 'm yatip', 'asal_daerah' => 'prabumulih', 'base_tonase' => 25.455],
            ['nama' => 'kelvin evindo', 'asal_daerah' => 'cengal', 'base_tonase' => 12.903],
            ['nama' => 'Mat jamil', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 6.353],
            ['nama' => 'mahput', 'asal_daerah' => 'pematang/oki', 'base_tonase' => 11.035],
            ['nama' => 'sopian rika', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 24.777],
            ['nama' => 'sopyan', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 3.799],
            ['nama' => 'hamami', 'asal_daerah' => 'OKU', 'base_tonase' => 7.684],
            ['nama' => 'dedi gustiadi', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 16.546],
            ['nama' => 'artini', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 4.186],
            ['nama' => 'yahmansyah', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 10.707],
            ['nama' => 'Sumardi', 'asal_daerah' => 'pematang/oki', 'base_tonase' => 7.134],
            ['nama' => 'candra loka', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 18.236],
            ['nama' => 'dedi irawan', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 6.095],
            ['nama' => 'sukartiman', 'asal_daerah' => 'prabumulih', 'base_tonase' => 8.469],
            ['nama' => 'sucipto', 'asal_daerah' => 'OKU', 'base_tonase' => 8.794],
            ['nama' => 'devis', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 6.972],
            ['nama' => 'h abdul ham', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 2.942],
            ['nama' => 'ujang surya', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 20.195],
            ['nama' => 'yabani', 'asal_daerah' => 'OKI', 'base_tonase' => 7.736],
            ['nama' => 'cecep supriyadi', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 17.259],
            ['nama' => 'arfis saudi', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 19.544],
            ['nama' => 'heryanto', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 11.781],
            ['nama' => 'apriadi', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 21.363],
            ['nama' => 'suharwan', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 5.645],
            ['nama' => 'fredi krosa', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 4.385],
            ['nama' => 'lekat', 'asal_daerah' => 'perabumulih', 'base_tonase' => 8.540],
            ['nama' => 'andrian adiyans', 'asal_daerah' => 'baturaja', 'base_tonase' => 2.521],
            ['nama' => 'bastiyar', 'asal_daerah' => 'musi', 'base_tonase' => 5.075],
            ['nama' => 'kamaludin', 'asal_daerah' => 'oki', 'base_tonase' => 4.224],
            ['nama' => 'juhri', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 31.130],
            ['nama' => 'iwama', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 16.410],
            ['nama' => 'andiko', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 9.470],
            ['nama' => 'meidiono', 'asal_daerah' => 'oki', 'base_tonase' => 15.749],
            ['nama' => 'aripin', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 11.231],
            ['nama' => 'hadi wijayanto', 'asal_daerah' => 'lahat', 'base_tonase' => 8.829],
            ['nama' => 'handoko hariya', 'asal_daerah' => 'prabumulih', 'base_tonase' => 5.389],
            ['nama' => 'sosi perwira', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 19.374],
            ['nama' => 'arihan', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 13.455],
            ['nama' => 'priska yes', 'asal_daerah' => 'lahat', 'base_tonase' => 8.490],
            ['nama' => 'juharsa', 'asal_daerah' => 'sekayu/muba', 'base_tonase' => 13.788],
            ['nama' => 'fajar ayenora', 'asal_daerah' => 'pendopo/Pali', 'base_tonase' => 29.608],
            ['nama' => 'dendi saputra', 'asal_daerah' => 'sungai keruh/ok', 'base_tonase' => 7.076],
            ['nama' => 'mohamad soleh', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 5.490],
            ['nama' => 'aidi', 'asal_daerah' => 'cengal/oki', 'base_tonase' => 7.037],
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

        // Sundays in July 2025: 6, 13, 20, 27
        $sundays = [6, 13, 20, 27];

        for ($day = 1; $day <= 31; $day++) {
            if (in_array($day, $sundays)) {
                continue;
            }

            $date = Carbon::create(2025, 7, $day);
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
