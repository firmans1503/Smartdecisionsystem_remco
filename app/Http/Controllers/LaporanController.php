<?php

namespace App\Http\Controllers;

use App\Models\Pemasok;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Hitung semua data MOORA, kembalikan array hasil_akhir yang sudah diranking.
     */
    public function hitungMoora($startDate = null, $endDate = null): array
    {
        $pemasoks = Pemasok::with(['transaksi' => function($query) use ($startDate, $endDate) {
            if ($startDate) $query->where('tanggal', '>=', $startDate);
            if ($endDate) $query->where('tanggal', '<=', $endDate);
        }])->get();

        $matriks = [];
        foreach ($pemasoks as $pemasok) {
            if ($pemasok->transaksi->count() == 0) continue;

            $c1_tonase    = $pemasok->transaksi->sum('jumlah'); // jumlah sudah dalam ton di DB
            $c2_frekuensi = $pemasok->transaksi->count();

            $totalMutuScore = 0;
            foreach ($pemasok->transaksi as $t) {
                $totalMutuScore += ($t->jenis == 'Kering' ? 5 : 3);
            }
            $c3_mutu     = $totalMutuScore / $c2_frekuensi;
            $c4_potongan = $pemasok->transaksi->sum('potongan');

            $matriks[$pemasok->id] = [
                'nama'   => $pemasok->nama,
                'daerah' => $pemasok->asal_daerah,
                'c1'     => $c1_tonase,
                'c2'     => $c2_frekuensi,
                'c3'     => $c3_mutu,
                'c4'     => $c4_potongan,
            ];
        }

        if (empty($matriks)) return ['hasil' => [], 'pembagi' => [], 'bobot' => []];

        // Ambil Bobot & Jenis dari DB
        $dbKriteria = Kriteria::all()->keyBy('kode');
        $bobot = [
            'c1' => (float) ($dbKriteria['C1']->bobot ?? 0),
            'c2' => (float) ($dbKriteria['C2']->bobot ?? 0),
            'c3' => (float) ($dbKriteria['C3']->bobot ?? 0),
            'c4' => (float) ($dbKriteria['C4']->bobot ?? 0),
        ];
        $jenis = [
            'c1' => $dbKriteria['C1']->jenis ?? 'Benefit',
            'c2' => $dbKriteria['C2']->jenis ?? 'Benefit',
            'c3' => $dbKriteria['C3']->jenis ?? 'Benefit',
            'c4' => $dbKriteria['C4']->jenis ?? 'Cost',
        ];

        // Normalisasi — pembagi = sqrt(sum of squares)
        $pembagi = ['c1' => 0, 'c2' => 0, 'c3' => 0, 'c4' => 0];
        foreach ($matriks as $m) {
            $pembagi['c1'] += pow($m['c1'], 2);
            $pembagi['c2'] += pow($m['c2'], 2);
            $pembagi['c3'] += pow($m['c3'], 2);
            $pembagi['c4'] += pow($m['c4'], 2);
        }
        foreach ($pembagi as $k => $v) {
            $pembagi[$k] = $v > 0 ? sqrt($v) : 1;
        }

        $hasil_akhir = [];
        foreach ($matriks as $id => $m) {
            // Normalisasi asli (Unweighted)
            $n1 = $pembagi['c1'] > 0 ? $m['c1'] / $pembagi['c1'] : 0;
            $n2 = $pembagi['c2'] > 0 ? $m['c2'] / $pembagi['c2'] : 0;
            $n3 = $pembagi['c3'] > 0 ? $m['c3'] / $pembagi['c3'] : 0;
            $n4 = $pembagi['c4'] > 0 ? $m['c4'] / $pembagi['c4'] : 0;

            // Optimasi (Normalisasi Terbobot)
            $nc1 = $n1 * $bobot['c1'];
            $nc2 = $n2 * $bobot['c2'];
            $nc3 = $n3 * $bobot['c3'];
            $nc4 = $n4 * $bobot['c4'];

            // Hitung Yi (Benefit - Cost)
            $yiBenefit = 0;
            $yiCost = 0;
            
            if ($jenis['c1'] == 'Benefit') $yiBenefit += $nc1; else $yiCost += $nc1;
            if ($jenis['c2'] == 'Benefit') $yiBenefit += $nc2; else $yiCost += $nc2;
            if ($jenis['c3'] == 'Benefit') $yiBenefit += $nc3; else $yiCost += $nc3;
            if ($jenis['c4'] == 'Benefit') $yiBenefit += $nc4; else $yiCost += $nc4;

            $yi = $yiBenefit - $yiCost;

            // Generate Catatan Narasi
            $catatanArr = [];
            $avgTonase = collect($matriks)->avg('c1');
            $avgFrekuensi = collect($matriks)->avg('c2');

            if ($m['c1'] > $avgTonase * 1.2) $catatanArr[] = "Tonase tinggi";
            elseif ($m['c1'] < $avgTonase * 0.8) $catatanArr[] = "Tonase rendah";

            if ($m['c3'] >= 4.5) $catatanArr[] = "Mutu sangat baik";
            elseif ($m['c3'] < 3.5) $catatanArr[] = "Mutu rendah";

            if ($m['c4'] > 5) $catatanArr[] = "Potongan besar";
            if ($m['c2'] > $avgFrekuensi * 1.2) $catatanArr[] = "Sangat loyal";

            $catatan = empty($catatanArr) ? "Performa stabil" : implode(", ", $catatanArr);

            $hasil_akhir[] = [
                'id'     => $id,
                'nama'   => $m['nama'],
                'daerah' => $m['daerah'],
                'c1'     => $m['c1'],
                'c2'     => $m['c2'],
                'c3'     => $m['c3'],
                'c4'     => $m['c4'],
                'n1'     => $n1,
                'n2'     => $n2,
                'n3'     => $n3,
                'n4'     => $n4,
                'nc1'    => $nc1,
                'nc2'    => $nc2,
                'nc3'    => $nc3,
                'nc4'    => $nc4,
                'yi'     => $yi,
                'catatan'=> $catatan,
            ];
        }

        usort($hasil_akhir, fn($a, $b) => $b['yi'] <=> $a['yi']);

        // Tambahkan kolom ranking & status setelah sort
        foreach ($hasil_akhir as $rank => &$row) {
            $row['rank'] = $rank + 1;
            
            // Aturan baru: Rank 1-100 Diterima, Rank > 100 Tidak Dipertimbangkan
            if ($row['rank'] <= 100) {
                $row['status'] = 'Diterima';
            } else {
                $row['status'] = 'Tidak Dipertimbangkan';
            }
        }
        unset($row);

        return [
            'hasil'   => $hasil_akhir,
            'pembagi' => $pembagi,
            'bobot'   => $bobot,
        ];
    }

    public function moora(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');

        $mooraData = $this->hitungMoora($startDate, $endDate);
        $semua     = $mooraData['hasil'];
        $pembagi   = $mooraData['pembagi'];
        $bobot     = $mooraData['bobot'];

        if (empty($semua)) {
            return view('pembelian.laporan', ['error' => 'Belum ada data transaksi untuk dievaluasi.']);
        }

        // Filter pencarian nama
        $search = $request->input('search', '');
        if ($search !== '') {
            $semua = array_values(array_filter($semua, fn($r) => stripos($r['nama'], $search) !== false));
        }

        // Filter status
        $statusFilter = $request->input('status', 'all');
        if ($statusFilter !== 'all') {
            $semua = array_values(array_filter($semua, fn($r) => $r['status'] === $statusFilter));
        }

        // Matriks & normalisasi untuk tab detail (dari data asli tanpa filter)
        $matriks         = array_column($mooraData['hasil'], null, 'id');
        $hasil_akhir_tab = $mooraData['hasil'];

        // Paginasi manual
        $perPage  = 10;
        $page     = max(1, (int) $request->input('page', 1));
        $total    = count($semua);
        $offset   = ($page - 1) * $perPage;
        $items    = array_slice($semua, $offset, $perPage);
        $lastPage = max(1, (int) ceil($total / $perPage));

        return view('pembelian.laporan', compact(
            'items', 'page', 'lastPage', 'total',
            'search', 'statusFilter',
            'matriks', 'hasil_akhir_tab',
            'pembagi', 'bobot',
            'startDate', 'endDate'
        ));
    }
    public function dashboard(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');

        $mooraData = $this->hitungMoora($startDate, $endDate);
        $semua     = $mooraData['hasil'];

        $totalPemasok   = count($semua);
        
        $queryTransaksi = \App\Models\Transaksi::query();
        if ($startDate) $queryTransaksi->where('tanggal', '>=', $startDate);
        if ($endDate)   $queryTransaksi->where('tanggal', '<=', $endDate);

        $totalTransaksi = $queryTransaksi->count();
        $totalTonase    = $queryTransaksi->sum('jumlah'); // jumlah sudah dalam ton di DB

        // Top 5 pemasok terbaik
        $top5 = array_slice($semua, 0, 5);

        // Hitung jumlah per status
        $countDiterima = count(array_filter($semua, fn($r) => $r['status'] === 'Diterima'));
        $countTidak    = count(array_filter($semua, fn($r) => $r['status'] === 'Tidak Dipertimbangkan'));

        // Data chart: Top 10 untuk bar chart (nama + Yi)
        $chartData = array_slice($semua, 0, 10);

        // Generate Analisis untuk Peringkat 1
        $topAnalysis = null;
        if (!empty($semua)) {
            $top = $semua[0];
            $avgTonase = collect($semua)->avg('c1');
            $avgMutu   = collect($semua)->avg('c3');
            
            $reasons = [];
            if ($top['c1'] > $avgTonase * 1.5) $reasons[] = "Volume tonase pengiriman jauh di atas rata-rata (" . number_format($top['c1'],1) . " Ton)";
            if ($top['c3'] >= 4.5) $reasons[] = "Kualitas mutu bahan baku sangat konsisten (Kering)";
            if ($top['c4'] == 0) $reasons[] = "Sangat bersih tanpa adanya potongan (0%)";
            if ($top['c2'] > 10) $reasons[] = "Tingkat loyalitas sangat tinggi dengan frekuensi pengiriman rutin";
            
            if (empty($reasons)) $reasons[] = "Memiliki kombinasi performa yang stabil di seluruh kriteria evaluasi";
            
            $topAnalysis = [
                'nama' => $top['nama'],
                'ringkasan' => "Pemasok ini menempati peringkat pertama karena " . implode(", serta ", $reasons) . ".",
                'skor' => number_format($top['yi'], 4)
            ];
        }

        $role = auth()->user()->role;
        $viewName = $role === 'pimpinan' ? 'pimpinan.index' : 'pembelian.index';

        return view($viewName, compact(
            'top5', 'totalPemasok', 'totalTransaksi', 'totalTonase',
            'countDiterima', 'countTidak',
            'chartData', 'topAnalysis', 'startDate', 'endDate'
        ));
    }

    public function exportExcel(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');
        $statusFilter = $request->input('status', 'all');

        $mooraData = $this->hitungMoora($startDate, $endDate);
        $semua     = $mooraData['hasil'];

        // Filter status
        if ($statusFilter !== 'all') {
            $semua = array_values(array_filter($semua, fn($r) => $r['status'] === $statusFilter));
        }

        $filename = "Laporan_MOORA_" . ($startDate ?: 'Awal') . "_sd_" . ($endDate ?: 'Akhir') . ".xls";

        return response()->view('pembelian.excel', [
            'data' => $semua,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'status' => $statusFilter
        ])
        ->header('Content-Type', 'application/vnd.ms-excel')
        ->header('Content-Disposition', "attachment; filename=\"$filename\"");
    }
}
