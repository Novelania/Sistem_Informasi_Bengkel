<?php

namespace App\Models;

use CodeIgniter\Model;

class DashboardModel extends Model
{
    public function getSummaryStats(): array
    {
        return [
            'total_pelanggan'     => 1284,
            'pelanggan_trend'     => '+12%',
            'total_kendaraan'     => 1642,
            'kendaraan_trend'     => '+8%',
            'antrean_servis'      => 14,
            'antrean_dikerjakan'  => 6,
            'pendapatan_hari_ini' => 4850000,
            'pendapatan_trend'    => '+18%',
        ];
    }

    public function getRevenueChart(): array
    {
        return [
            '7d' => [
                'labels' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                'values' => [3250000, 4120000, 3890000, 5240000, 4680000, 6150000, 4850000],
            ],
            '30d' => [
                'labels' => ['Mg 1', 'Mg 2', 'Mg 3', 'Mg 4'],
                'values' => [24600000, 28950000, 31400000, 32180000],
            ],
            '12m' => [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                'values' => [
                    72500000, 68900000, 81200000, 77400000, 85600000, 91300000,
                    88700000, 94500000, 90200000, 98400000, 102800000, 114600000,
                ],
            ],
        ];
    }

    public function getStatusBreakdown(): array
    {
        return [
            'antre'      => 4,
            'dikerjakan' => 6,
            'selesai'    => 12,
        ];
    }

    public function getActiveMechanics(): array
    {
        return [
            ['initials' => 'AP', 'name' => 'Andi Pratama', 'role' => 'Spesialis Mesin Mobil', 'tasks' => '2 unit aktif'],
            ['initials' => 'RH', 'name' => 'Rizal Hidayat', 'role' => 'Teknisi Motor & Injeksi', 'tasks' => '2 unit aktif'],
            ['initials' => 'DK', 'name' => 'Dedi Kurniawan', 'role' => 'Spesialis Kaki-kaki & AC', 'tasks' => '2 unit aktif'],
        ];
    }

    public function getRecentQueues(): array
    {
        return [
            [
                'kode'      => 'SRV-2026-0142',
                'waktu'     => '10:45 WIB',
                'pelanggan' => 'Budi Santoso',
                'telepon'   => '0812-3456-7890',
                'kendaraan' => 'Toyota Avanza 1.5 G',
                'jenis'     => 'Mobil',
                'plat'      => 'B 1842 KZT',
                'layanan'   => 'Servis Berkala & Ganti Oli',
                'mekanik'   => 'Andi Pratama',
                'estimasi'  => 650000,
                'status'    => 'Dikerjakan',
            ],
            [
                'kode'      => 'SRV-2026-0141',
                'waktu'     => '10:20 WIB',
                'pelanggan' => 'Siti Rahmawati',
                'telepon'   => '0857-9988-1122',
                'kendaraan' => 'Honda Vario 160',
                'jenis'     => 'Motor',
                'plat'      => 'B 4412 TXR',
                'layanan'   => 'Tune Up & Cek CVT',
                'mekanik'   => 'Rizal Hidayat',
                'estimasi'  => 185000,
                'status'    => 'Dikerjakan',
            ],
            [
                'kode'      => 'SRV-2026-0140',
                'waktu'     => '10:05 WIB',
                'pelanggan' => 'Dimas Saputra',
                'telepon'   => '0813-7765-4321',
                'kendaraan' => 'Yamaha NMAX Connected',
                'jenis'     => 'Motor',
                'plat'      => 'D 5920 UBA',
                'layanan'   => 'Ganti Kampas Rem Depan',
                'mekanik'   => 'Menunggu',
                'estimasi'  => 140000,
                'status'    => 'Antre',
            ],
        ];
    }
}
