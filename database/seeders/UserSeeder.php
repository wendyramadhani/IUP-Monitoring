<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 3 Super Admin accounts
        $superAdmins = [
            ['name' => 'dirpendik1', 'role' => 'super_admin', 'department_id' => null],
            ['name' => 'dirpendik2', 'role' => 'super_admin', 'department_id' => null],
            ['name' => 'dirpendik3', 'role' => 'super_admin', 'department_id' => null],
        ];

        foreach ($superAdmins as $admin) {
            User::create([
                'name' => $admin['name'],
                'role' => $admin['role'],
                'department_id' => $admin['department_id'],
                'password' => Hash::make('password123'), // Default password
            ]);
        }

        // Create Admin Prodi accounts 
        $adminProdi = [
            // FSAD (1-6)
            ['name' => 'admin_fisika', 'department_id' => 1],
            ['name' => 'admin_matematika', 'department_id' => 2],
            ['name' => 'admin_statistika', 'department_id' => 3],
            ['name' => 'admin_kimia', 'department_id' => 4],
            ['name' => 'admin_biologi', 'department_id' => 5],
            ['name' => 'admin_aktuaria', 'department_id' => 6],

            // FT-IRS (7-11)
            ['name' => 'admin_teknik_mesin', 'department_id' => 7],
            ['name' => 'admin_teknik_kimia', 'department_id' => 8],
            ['name' => 'admin_teknik_fisika', 'department_id' => 9],
            ['name' => 'admin_teknik_sistem_industri', 'department_id' => 10],
            ['name' => 'admin_teknik_material', 'department_id' => 11],

            // FT-SPK (12-17)
            ['name' => 'admin_teknik_sipil', 'department_id' => 12],
            ['name' => 'admin_arsitektur', 'department_id' => 13],
            ['name' => 'admin_teknik_lingkungan', 'department_id' => 14],
            ['name' => 'admin_perencanaan_wilayah_kota', 'department_id' => 15],
            ['name' => 'admin_teknik_geomatika', 'department_id' => 16],
            ['name' => 'admin_teknik_geofisika', 'department_id' => 17],

            // FV (18-23)
            ['name' => 'admin_teknik_infrastruktur_sipil', 'department_id' => 18],
            ['name' => 'admin_teknik_mesin_industri', 'department_id' => 19],
            ['name' => 'admin_teknik_elektro_otomasi', 'department_id' => 20],
            ['name' => 'admin_teknik_kimia_industri', 'department_id' => 21],
            ['name' => 'admin_teknik_instrumentasi', 'department_id' => 22],
            ['name' => 'admin_statistika_bisnis', 'department_id' => 23],

            // FK & K (24-26)
            ['name' => 'admin_teknologi_kedokteran', 'department_id' => 24],
            ['name' => 'admin_kedokteran', 'department_id' => 25],
            ['name' => 'admin_pendidikan_profesi_dokter', 'department_id' => 26],

            // FTK (27-30)
            ['name' => 'admin_teknik_perkapalan', 'department_id' => 27],
            ['name' => 'admin_teknik_sistem_perkapalan', 'department_id' => 28],
            ['name' => 'admin_teknik_kelautan', 'department_id' => 29],
            ['name' => 'admin_teknik_transportasi_laut', 'department_id' => 30],

            // FT-EIC (31-36)
            ['name' => 'admin_teknik_elektro', 'department_id' => 31],
            ['name' => 'admin_teknik_biomedik', 'department_id' => 32],
            ['name' => 'admin_teknik_komputer', 'department_id' => 33],
            ['name' => 'admin_teknik_informatika', 'department_id' => 34],
            ['name' => 'admin_sistem_informasi', 'department_id' => 35],
            ['name' => 'admin_teknologi_informasi', 'department_id' => 36],

            // F-DKBD (37-41)
            ['name' => 'admin_desain_produk_industri', 'department_id' => 37],
            ['name' => 'admin_desain_interior', 'department_id' => 38],
            ['name' => 'admin_desain_komunikasi_visual', 'department_id' => 39],
            ['name' => 'admin_manajemen_bisnis', 'department_id' => 40],
            ['name' => 'admin_studi_pembangunan', 'department_id' => 41],

            // SIMT (42)
            ['name' => 'admin_manajemen_teknologi', 'department_id' => 42],
        ];

        foreach ($adminProdi as $prodi) {
            User::create([
                'name' => $prodi['name'],
                'role' => 'admin_prodi',
                'department_id' => $prodi['department_id'],
                'password' => Hash::make('password123'), // Default password
            ]);
        }
    }
}
