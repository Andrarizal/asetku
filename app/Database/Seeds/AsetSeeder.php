<?php

namespace App\Database\Seeds;

use App\Models\AsetModel;
use CodeIgniter\Database\Seeder;

class AsetSeeder extends Seeder
{
    public function run()
    {
        $model = new AsetModel();

        if ($model->countAllResults() > 0) {
            return;
        }

        $model->insertBatch([
            [
                'kode_aset'  => 'PC001',
                'nama_aset'  => 'Komputer admin rekam medis',
                'lokasi'     => 'Ruang Rekam Medis',
                'kondisi'    => 'baik',
                'keterangan' => 'Dipakai petugas pendaftaran berkas.',
            ],
            [
                'kode_aset'  => 'PC002',
                'nama_aset'  => 'Komputer kasir farmasi',
                'lokasi'     => 'Farmasi Rawat Jalan',
                'kondisi'    => 'baik',
                'keterangan' => null,
            ],
            [
                'kode_aset'  => 'PRN001',
                'nama_aset'  => 'Printer laser',
                'lokasi'     => 'Ruang Rekam Medis',
                'kondisi'    => 'rusak',
                'keterangan' => 'Kertas macet. Menunggu suku cadang.',
            ],
            [
                'kode_aset'  => 'SW001',
                'nama_aset'  => 'Switch 24 port',
                'lokasi'     => 'Ruang Server',
                'kondisi'    => 'baik',
                'keterangan' => 'Rack A, posisi U12.',
            ],
            [
                'kode_aset'  => 'KB001',
                'nama_aset'  => 'Keyboard',
                'lokasi'     => 'Pendaftaran',
                'kondisi'    => 'baik',
                'keterangan' => null,
            ],
            [
                'kode_aset'  => 'MN001',
                'nama_aset'  => 'Monitor 24 inci',
                'lokasi'     => 'Poli Umum',
                'kondisi'    => 'baik',
                'keterangan' => null,
            ],
            [
                'kode_aset'  => 'UPS001',
                'nama_aset'  => 'UPS 1200VA',
                'lokasi'     => 'Ruang Server',
                'kondisi'    => 'baik',
                'keterangan' => 'Baterai diganti Januari.',
            ],
            [
                'kode_aset'  => 'LAP001',
                'nama_aset'  => 'Laptop jaga',
                'lokasi'     => 'IGD',
                'kondisi'    => 'rusak',
                'keterangan' => 'Baterai tidak mengisi.',
            ],
            [
                'kode_aset'  => 'AP001',
                'nama_aset'  => 'Access point',
                'lokasi'     => 'Lantai 2',
                'kondisi'    => 'baik',
                'keterangan' => null,
            ],
            [
                'kode_aset'  => 'SCN001',
                'nama_aset'  => 'Scanner dokumen',
                'lokasi'     => 'Ruang Rekam Medis',
                'kondisi'    => 'baik',
                'keterangan' => 'Untuk berkas lama.',
            ],
            [
                'kode_aset'  => 'PC003',
                'nama_aset'  => 'Komputer radiologi',
                'lokasi'     => 'Radiologi',
                'kondisi'    => 'baik',
                'keterangan' => null,
            ],
            [
                'kode_aset'  => 'PRN002',
                'nama_aset'  => 'Printer thermal',
                'lokasi'     => 'Kasir',
                'kondisi'    => 'rusak',
                'keterangan' => 'Hasil cetak pudar.',
            ],
        ]);
    }
}
