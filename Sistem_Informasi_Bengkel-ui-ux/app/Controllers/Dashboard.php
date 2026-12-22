<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // 1. KPI Cards ($stats)
        $totalPelanggan = $db->table('pelanggan')->countAllResults();
        $totalKendaraan = $db->table('kendaraan')->countAllResults();
        $antreanServis  = $db->table('transaksi_servis')
                             ->whereIn('status', ['Antre', 'Dikerjakan'])
                             ->countAllResults();
        $dikerjakan     = $db->table('transaksi_servis')
                             ->where('status', 'Dikerjakan')
                             ->countAllResults();

        $today = date('Y-m-d');
        $pendapatanRow = $db->table('transaksi_servis')
                            ->selectSum('nominal_bayar', 'total')
                            ->where('DATE(tgl_masuk)', $today)
                            ->get()
                            ->getRowArray();
        $pendapatanHariIni = (float) ($pendapatanRow['total'] ?? 0);

        $stats = [
            'total_pelanggan'     => $totalPelanggan,
            'pelanggan_trend'     => 'Aktif',
            'total_kendaraan'     => $totalKendaraan,
            'kendaraan_trend'     => 'Terdaftar',
            'antrean_servis'      => $antreanServis,
            'antrean_dikerjakan'  => $dikerjakan,
            'pendapatan_hari_ini' => $pendapatanHariIni,
            'pendapatan_trend'    => 'Hari ini',
        ];

        // 2. Status Breakdown ($statusBreakdown)
        $statusBreakdown = [
            'antre'      => $db->table('transaksi_servis')->where('status', 'Antre')->countAllResults(),
            'dikerjakan' => $dikerjakan,
            'selesai'    => $db->table('transaksi_servis')->where('status', 'Selesai')->countAllResults(),
        ];

        // 3. Mekanik Aktif ($activeMechanics)
        $mechanicsRaw = $db->table('mekanik')
                           ->orderBy('nama_mekanik', 'ASC')
                           ->limit(5)
                           ->get()
                           ->getResultArray();

        $activeMechanics = [];
        foreach ($mechanicsRaw as $m) {
            $words    = explode(' ', trim($m['nama_mekanik']));
            $initials = '';
            foreach (array_slice($words, 0, 2) as $w) {
                $initials .= strtoupper(substr($w, 0, 1));
            }

            $activeTasks = $db->table('transaksi_servis')
                              ->where('id_mekanik', $m['id_mekanik'])
                              ->whereIn('status', ['Antre', 'Dikerjakan'])
                              ->countAllResults();

            $activeMechanics[] = [
                'initials' => $initials ?: 'MK',
                'name'     => $m['nama_mekanik'],
                'role'     => $m['keahlian'],
                'tasks'    => $activeTasks . ' unit aktif',
            ];
        }

        // 4. Antrean Servis Terbaru ($recentQueues)
        $queuesRaw = $db->table('transaksi_servis t')
                        ->select('t.*, k.plat_nomor, k.merek, k.tipe, k.jenis_kendaraan, p.nama_pelanggan, p.no_telepon, m.nama_mekanik')
                        ->join('kendaraan k', 'k.id_kendaraan = t.id_kendaraan')
                        ->join('pelanggan p', 'p.id_pelanggan = k.id_pelanggan')
                        ->join('mekanik m', 'm.id_mekanik = t.id_mekanik')
                        ->orderBy('t.id_transaksi', 'DESC')
                        ->limit(8)
                        ->get()
                        ->getResultArray();

        $recentQueues = [];
        foreach ($queuesRaw as $q) {
            $recentQueues[] = [
                'kode'      => $q['no_nota'],
                'waktu'     => date('H:i', strtotime($q['tgl_masuk'])) . ' WIB',
                'pelanggan' => $q['nama_pelanggan'],
                'telepon'   => $q['no_telepon'],
                'kendaraan' => $q['merek'] . ' ' . $q['tipe'],
                'jenis'     => $q['jenis_kendaraan'],
                'plat'      => $q['plat_nomor'],
                'layanan'   => $q['keluhan'],
                'mekanik'   => $q['nama_mekanik'],
                'estimasi'  => (float) $q['total_biaya'],
                'status'    => $q['status'],
            ];
        }

        // 5. Grafik Pendapatan ($revenueChart) - 7 hari terakhir asli + 30d/12m sederhana
        $labels7d = [];
        $values7d = [];
        for ($i = 6; $i >= 0; $i--) {
            $tgl        = date('Y-m-d', strtotime("-$i days"));
            $labels7d[] = date('d M', strtotime($tgl));
            $row        = $db->table('transaksi_servis')
                             ->selectSum('nominal_bayar', 'total')
                             ->where('DATE(tgl_masuk)', $tgl)
                             ->get()
                             ->getRowArray();
            $values7d[] = (float) ($row['total'] ?? 0);
        }

        $revenueChart = [
            '7d' => [
                'labels' => $labels7d,
                'values' => $values7d,
            ],
            '30d' => [
                'labels' => ['Mg 1', 'Mg 2', 'Mg 3', 'Mg 4'],
                'values' => [0, 0, 0, array_sum($values7d)],
            ],
            '12m' => [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                'values' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, array_sum($values7d)],
            ],
        ];

        return view('dashboard/index', [
            'stats'           => $stats,
            'statusBreakdown' => $statusBreakdown,
            'activeMechanics' => $activeMechanics,
            'recentQueues'    => $recentQueues,
            'revenueChart'    => $revenueChart,
        ]);
    }
}