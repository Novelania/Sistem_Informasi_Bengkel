<?php

namespace App\Models;

use CodeIgniter\Model;

class DashboardModel extends Model
{
    public function getSummaryStats(): array
    {
        $db = \Config\Database::connect();

        $totalPelanggan = $db->table('pelanggan')->countAllResults();
        $totalKendaraan = $db->table('kendaraan')->countAllResults();

        $antreanServis = $db->table('transaksi_servis')
            ->whereIn('LOWER(status)', ['antre', 'antrean', 'dikerjakan', 'diproses', 'menunggu sparepart'])
            ->countAllResults();

        $antreanDikerjakan = $db->table('transaksi_servis')
            ->whereIn('LOWER(status)', ['dikerjakan', 'diproses'])
            ->countAllResults();

        $dateCol = $this->resolveTransactionDateColumn($db);
        $pendapatanHariIni = 0.0;

        if ($dateCol !== null) {
            $row = $db->table('transaksi_servis')
                ->select('COALESCE(SUM(COALESCE(nominal_bayar, total_biaya)), 0) AS total', false)
                ->whereIn('LOWER(status)', ['selesai', 'lunas'])
                ->where("DATE({$dateCol}) = CURRENT_DATE", null, false)
                ->get()
                ->getRow();
            $pendapatanHariIni = (float) ($row->total ?? 0);
        }

        return [
            'total_pelanggan'     => $totalPelanggan,
            'pelanggan_trend'     => '+12%',
            'total_kendaraan'     => $totalKendaraan,
            'kendaraan_trend'     => '+8%',
            'antrean_servis'      => $antreanServis,
            'antrean_dikerjakan'  => $antreanDikerjakan,
            'pendapatan_hari_ini' => $pendapatanHariIni,
            'pendapatan_trend'    => '+18%',
        ];
    }

    public function getRevenueChart(): array
    {
        $db = \Config\Database::connect();
        $dateCol = $this->resolveTransactionDateColumn($db);

        $empty = [
            '7d'  => ['labels' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'], 'values' => [0, 0, 0, 0, 0, 0, 0]],
            '30d' => ['labels' => ['Mg 1', 'Mg 2', 'Mg 3', 'Mg 4'], 'values' => [0, 0, 0, 0]],
            '12m' => ['labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'], 'values' => array_fill(0, 12, 0)],
        ];

        if ($dateCol === null) {
            return $empty;
        }

        // 7 hari terakhir
        $dayMap = [0 => 'Min', 1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab'];
        $rows7d = $db->table('transaksi_servis')
            ->select("DATE({$dateCol}) AS tgl, EXTRACT(DOW FROM {$dateCol})::int AS dow, COALESCE(SUM(COALESCE(nominal_bayar, total_biaya)), 0) AS total", false)
            ->whereIn('LOWER(status)', ['selesai', 'lunas'])
            ->where("{$dateCol} IS NOT NULL", null, false)
            ->where("DATE({$dateCol}) >= CURRENT_DATE - INTERVAL '6 days'", null, false)
            ->groupBy("DATE({$dateCol}), EXTRACT(DOW FROM {$dateCol})", false)
            ->orderBy('tgl', 'ASC')
            ->get()
            ->getResultArray();

        $labels7d = [];
        $values7d = [];
        for ($i = 6; $i >= 0; $i--) {
            $ts = strtotime("-{$i} days");
            $ymd = date('Y-m-d', $ts);
            $dow = (int) date('w', $ts);
            $labels7d[] = $dayMap[$dow];

            $sum = 0.0;
            foreach ($rows7d as $r) {
                if ($r['tgl'] === $ymd) {
                    $sum = (float) $r['total'];
                    break;
                }
            }
            $values7d[] = $sum;
        }

        // 30 hari terakhir (4 bucket mingguan)
        $rows30d = $db->table('transaksi_servis')
            ->select("FLOOR((CURRENT_DATE - DATE({$dateCol})) / 7)::int AS bucket, COALESCE(SUM(COALESCE(nominal_bayar, total_biaya)), 0) AS total", false)
            ->whereIn('LOWER(status)', ['selesai', 'lunas'])
            ->where("{$dateCol} IS NOT NULL", null, false)
            ->where("DATE({$dateCol}) >= CURRENT_DATE - INTERVAL '27 days'", null, false)
            ->groupBy("FLOOR((CURRENT_DATE - DATE({$dateCol})) / 7)", false)
            ->get()
            ->getResultArray();

        $buckets30d = [3 => 0.0, 2 => 0.0, 1 => 0.0, 0 => 0.0];
        foreach ($rows30d as $r) {
            $b = (int) $r['bucket'];
            if (array_key_exists($b, $buckets30d)) {
                $buckets30d[$b] = (float) $r['total'];
            }
        }

        // 12 bulan (tahun berjalan)
        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $rows12m = $db->table('transaksi_servis')
            ->select("EXTRACT(MONTH FROM {$dateCol})::int AS bln, COALESCE(SUM(COALESCE(nominal_bayar, total_biaya)), 0) AS total", false)
            ->whereIn('LOWER(status)', ['selesai', 'lunas'])
            ->where("{$dateCol} IS NOT NULL", null, false)
            ->where("EXTRACT(YEAR FROM {$dateCol}) = EXTRACT(YEAR FROM CURRENT_DATE)", null, false)
            ->groupBy("EXTRACT(MONTH FROM {$dateCol})", false)
            ->get()
            ->getResultArray();

        $values12m = array_fill(0, 12, 0.0);
        foreach ($rows12m as $r) {
            $idx = ((int) $r['bln']) - 1;
            if ($idx >= 0 && $idx < 12) {
                $values12m[$idx] = (float) $r['total'];
            }
        }

        return [
            '7d'  => ['labels' => $labels7d, 'values' => $values7d],
            '30d' => [
                'labels' => ['Mg 1', 'Mg 2', 'Mg 3', 'Mg 4'],
                'values' => [$buckets30d[3], $buckets30d[2], $buckets30d[1], $buckets30d[0]],
            ],
            '12m' => ['labels' => $monthNames, 'values' => $values12m],
        ];
    }

    public function getStatusBreakdown(): array
    {
        $db = \Config\Database::connect();

        $rows = $db->table('transaksi_servis')
            ->select('LOWER(status) AS status_key, COUNT(*) AS jumlah', false)
            ->groupBy('LOWER(status)', false)
            ->get()
            ->getResultArray();

        $breakdown = [
            'antre'      => 0,
            'dikerjakan' => 0,
            'selesai'    => 0,
        ];

        foreach ($rows as $row) {
            $key = (string) ($row['status_key'] ?? '');
            $jml = (int) ($row['jumlah'] ?? 0);

            if (in_array($key, ['antre', 'antrean', 'menunggu sparepart'], true)) {
                $breakdown['antre'] += $jml;
            } elseif (in_array($key, ['dikerjakan', 'diproses', 'proses'], true)) {
                $breakdown['dikerjakan'] += $jml;
            } elseif (in_array($key, ['selesai', 'lunas'], true)) {
                $breakdown['selesai'] += $jml;
            }
        }

        return $breakdown;
    }

    public function getActiveMechanics(): array
    {
        $db = \Config\Database::connect();

        $mechanics = $db->table('mekanik')
            ->select('id_mekanik, nama_mekanik, keahlian, status_tersedia')
            ->orderBy('nama_mekanik', 'ASC')
            ->get()
            ->getResultArray();

        $activeCounts = $db->table('transaksi_servis')
            ->select('id_mekanik, COUNT(*) AS total_aktif')
            ->whereIn('LOWER(status)', ['dikerjakan', 'diproses', 'antre', 'antrean'])
            ->where('id_mekanik IS NOT NULL', null, false)
            ->groupBy('id_mekanik')
            ->get()
            ->getResultArray();

        $countMap = [];
        foreach ($activeCounts as $c) {
            $countMap[(int) $c['id_mekanik']] = (int) $c['total_aktif'];
        }

        $result = [];
        foreach ($mechanics as $m) {
            $id = (int) $m['id_mekanik'];
            $nama = (string) ($m['nama_mekanik'] ?? '');
            $parts = preg_split('/\s+/', trim($nama)) ?: [];
            $initials = strtoupper(
                substr($parts[0] ?? '', 0, 1) . substr($parts[1] ?? ($parts[0] ?? ''), 0, 1)
            );

            $aktif = $countMap[$id] ?? 0;

            $result[] = [
                'initials' => $initials !== '' ? $initials : 'MK',
                'name'     => $nama,
                'role'     => (string) ($m['keahlian'] ?? 'Mekanik'),
                'tasks'    => $aktif . ' unit aktif',
            ];
        }

        return $result;
    }

    public function getRecentQueues(int $limit = 5): array
    {
        $db = \Config\Database::connect();
        $dateCol = $this->resolveTransactionDateColumn($db);

        $selectCols = [
            'transaksi_servis.id_transaksi',
            'transaksi_servis.no_nota',
            'transaksi_servis.keluhan',
            'transaksi_servis.status',
            'transaksi_servis.total_biaya',
            'kendaraan.plat_nomor',
            'kendaraan.jenis_kendaraan',
            'kendaraan.merek',
            'kendaraan.tipe',
            'pelanggan.nama_pelanggan',
            'pelanggan.no_telepon',
            'mekanik.nama_mekanik',
        ];

        if ($dateCol !== null) {
            $selectCols[] = "transaksi_servis.{$dateCol} AS waktu_transaksi";
        }

        $rows = $db->table('transaksi_servis')
            ->select(implode(', ', $selectCols), false)
            ->join('kendaraan', 'kendaraan.id_kendaraan = transaksi_servis.id_kendaraan', 'left')
            ->join('pelanggan', 'pelanggan.id_pelanggan = kendaraan.id_pelanggan', 'left')
            ->join('mekanik', 'mekanik.id_mekanik = transaksi_servis.id_mekanik', 'left')
            ->orderBy('transaksi_servis.id_transaksi', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();

        $result = [];
        foreach ($rows as $r) {
            $waktu = '-';
            if (!empty($r['waktu_transaksi'])) {
                $ts = strtotime((string) $r['waktu_transaksi']);
                if ($ts !== false) {
                    $waktu = date('H:i', $ts) . ' WIB';
                }
            }

            $kendaraan = trim(((string) ($r['merek'] ?? '')) . ' ' . ((string) ($r['tipe'] ?? '')));

            $result[] = [
                'kode'      => (string) ($r['no_nota'] ?? ('SRV-' . ($r['id_transaksi'] ?? ''))),
                'waktu'     => $waktu,
                'pelanggan' => (string) ($r['nama_pelanggan'] ?? '-'),
                'telepon'   => (string) ($r['no_telepon'] ?? '-'),
                'kendaraan' => $kendaraan !== '' ? $kendaraan : '-',
                'jenis'     => (string) ($r['jenis_kendaraan'] ?? '-'),
                'plat'      => (string) ($r['plat_nomor'] ?? '-'),
                'layanan'   => (string) ($r['keluhan'] ?? '-'),
                'mekanik'   => (string) ($r['nama_mekanik'] ?? 'Menunggu'),
                'estimasi'  => (float) ($r['total_biaya'] ?? 0),
                'status'    => (string) ($r['status'] ?? 'Antre'),
            ];
        }

        return $result;
    }

    private function resolveTransactionDateColumn($db): ?string
    {
        $candidates = ['tgl_masuk', 'tanggal_masuk', 'created_at', 'tgl_selesai'];
        $fields = $db->getFieldNames('transaksi_servis');

        foreach ($candidates as $col) {
            if (in_array($col, $fields, true)) {
                return $col;
            }
        }

        return null;
    }
}
