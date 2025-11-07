<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            // FSAD (1-6)
            ['name' => 'Fisika', 'faculty' => 'FSAD'],
            ['name' => 'Matematika', 'faculty' => 'FSAD'],
            ['name' => 'Statistika', 'faculty' => 'FSAD'],
            ['name' => 'Kimia', 'faculty' => 'FSAD'],
            ['name' => 'Biologi', 'faculty' => 'FSAD'],
            ['name' => 'Aktuaria', 'faculty' => 'FSAD'],

            // FT-IRS (7-11)
            ['name' => 'Teknik Mesin', 'faculty' => 'FT-IRS'],
            ['name' => 'Teknik Kimia', 'faculty' => 'FT-IRS'],
            ['name' => 'Teknik Fisika', 'faculty' => 'FT-IRS'],
            ['name' => 'Teknik Sistem dan Industri', 'faculty' => 'FT-IRS'],
            ['name' => 'Teknik Material', 'faculty' => 'FT-IRS'],

            // FT-SPK (12-17)
            ['name' => 'Teknik Sipil', 'faculty' => 'FT-SPK'],
            ['name' => 'Arsitektur', 'faculty' => 'FT-SPK'],
            ['name' => 'Teknik Lingkungan', 'faculty' => 'FT-SPK'],
            ['name' => 'Perencanaan Wilayah dan Kota', 'faculty' => 'FT-SPK'],
            ['name' => 'Teknik Geomatika', 'faculty' => 'FT-SPK'],
            ['name' => 'Teknik Geofisika', 'faculty' => 'FT-SPK'],

            // FV (18-23)
            ['name' => 'Teknik Infrastruktur Sipil', 'faculty' => 'FV'],
            ['name' => 'Teknik Mesin Industri', 'faculty' => 'FV'],
            ['name' => 'Teknik Elektro Otomasi', 'faculty' => 'FV'],
            ['name' => 'Teknik Kimia Industri', 'faculty' => 'FV'],
            ['name' => 'Teknik Instrumentasi', 'faculty' => 'FV'],
            ['name' => 'Statistika Bisnis', 'faculty' => 'FV'],

            // Fakultas Kedokteran dan Kesehatan (24-26)
            ['name' => 'Teknologi Kedokteran', 'faculty' => 'FK & K'],
            ['name' => 'Kedokteran', 'faculty' => 'FK & K'],
            ['name' => 'Pendidikan Profesi Dokter', 'faculty' => 'FK & K'],

            // FTK (27-30)
            ['name' => 'Teknik Perkapalan', 'faculty' => 'FTK'],
            ['name' => 'Teknik Sistem Perkapalan', 'faculty' => 'FTK'],
            ['name' => 'Teknik Kelautan', 'faculty' => 'FTK'],
            ['name' => 'Teknik Transportasi Laut', 'faculty' => 'FTK'],

            // FT-EIC (31-36)
            ['name' => 'Teknik Elektro', 'faculty' => 'FT-EIC'],
            ['name' => 'Teknik Biomedik', 'faculty' => 'FT-EIC'],
            ['name' => 'Teknik Komputer', 'faculty' => 'FT-EIC'],
            ['name' => 'Teknik Informatika', 'faculty' => 'FT-EIC'],
            ['name' => 'Sistem Informasi', 'faculty' => 'FT-EIC'],
            ['name' => 'Teknologi Informasi', 'faculty' => 'FT-EIC'],

            // F-DKBD (37-41)
            ['name' => 'Desain Produk Industri', 'faculty' => 'F-DKBD'],
            ['name' => 'Desain Interior', 'faculty' => 'F-DKBD'],
            ['name' => 'Desain Komunikasi Visual', 'faculty' => 'F-DKBD'],
            ['name' => 'Manajemen Bisnis', 'faculty' => 'F-DKBD'],
            ['name' => 'Studi Pembangunan', 'faculty' => 'F-DKBD'],

            // SIMT (42)
            ['name' => 'Manajemen Teknologi', 'faculty' => 'SIMT'],
        ];

        foreach ($departments as $department) {
            Department::create($department);
        }
    }
}