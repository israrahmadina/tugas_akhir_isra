<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Penyuluh;
use App\Models\Lembaga;
use App\Models\KelompokUsaha;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin
        $adminRole = Role::where('role_name', 'Admin')->first();
        if ($adminRole) {
            User::firstOrCreate(
                ['email' => 'admin@pelaporan.com'],
                [
                    'user_id'  => 'USR001',
                    'role_id'  => $adminRole->role_id,
                    'nama'     => 'Administrator Utama',
                    'password' => Hash::make('password'),
                ]
            );
        }

        // 2. Kepala KPHL
        $kepalaKphlRole = Role::where('role_name', 'Kepala KPHL')->first();
        if ($kepalaKphlRole) {
            User::firstOrCreate(
                ['email' => 'kepalakphl@pelaporan.com'],
                [
                    'user_id'  => 'USR002',
                    'role_id'  => $kepalaKphlRole->role_id,
                    'nama'     => 'Kepala KPHL',
                    'password' => Hash::make('password'),
                ]
            );
        }

        // 3. Seksi
        $seksiRole = Role::where('role_name', 'Seksi')->first();
        if ($seksiRole) {
            User::firstOrCreate(
                ['email' => 'seksi@pelaporan.com'],
                [
                    'user_id'  => 'USR003',
                    'role_id'  => $seksiRole->role_id,
                    'nama'     => 'Petugas Seksi',
                    'password' => Hash::make('password'),
                ]
            );
        }

        // 4. Penyuluh
        $penyuluhRole = Role::where('role_name', 'Penyuluh')->first();
        if ($penyuluhRole) {
            $userPenyuluh = User::firstOrCreate(
                ['email' => 'penyuluh@pelaporan.com'],
                [
                    'user_id'        => 'USR004',
                    'role_id'        => $penyuluhRole->role_id,
                    'nama'           => 'Budi Penyuluh',
                    'contact_person' => '081234567890',
                    'password'       => Hash::make('password'),
                ]
            );

            Penyuluh::firstOrCreate(
                ['user_id' => $userPenyuluh->user_id],
                [
                    'nip_penyuluh' => '123456789012345678',
                    'kode_penyuluh' => 'P0001',
                    'jabatan'       => 'Penyelia',
                ]
            );
        }

        // 5. Lembaga
        $lembagaRole = Role::where('role_name', 'Lembaga')->first();
        if ($lembagaRole) {
            $userLembaga = User::firstOrCreate(
                ['email' => 'lembaga@pelaporan.com'],
                [
                    'user_id'  => 'USR005',
                    'role_id'  => $lembagaRole->role_id,
                    'nama'     => 'Ketua Lembaga',
                    'password' => Hash::make('password'),
                ]
            );

            Lembaga::firstOrCreate(
                ['user_id' => $userLembaga->user_id],
                [
                    'lembaga_id'   => 'LBG001',
                    'nip_penyuluh' => '123456789012345678',
                    'nama_lembaga' => 'Lembaga Hutan Makmur',
                    'kode_lembaga' => 'LBG01',
                    'SK_penetapan' => 'SK.88/KPHL-LBG/2026',
                ]
            );
        }

        // 6. Kelompok Binaan
        $kelompokRole = Role::whereIn('role_name', ['Kelompok Binaan', 'Kelompok Usaha'])->first();
        if ($kelompokRole) {
            $userKelompok = User::firstOrCreate(
                ['email' => 'kelompok@pelaporan.com'],
                [
                    'user_id'  => 'USR006',
                    'role_id'  => $kelompokRole->role_id,
                    'nama'     => 'Ketua Kelompok Binaan',
                    'password' => Hash::make('password'),
                ]
            );

            KelompokUsaha::firstOrCreate(
                ['user_id' => $userKelompok->user_id],
                [
                    'kelompok_id'       => 'KLU001',
                    'nama_usaha'        => 'Kelompok Usaha Hutan Lestari',
                    'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
                    'legalitas_perizinan' => 'Izin Pemanfaatan Hutan Kemasyarakatan',
                    'alamat_lengkap'    => 'Jl. Raya Kehutanan No. 45, Padang',
                ]
            );

            $userKelompok2 = User::firstOrCreate(
                ['email' => 'kps_kelompok@pelaporan.com'],
                [
                    'user_id'  => 'USR007',
                    'role_id'  => $kelompokRole->role_id,
                    'nama'     => 'Ketua KPS Hutan Makmur',
                    'password' => Hash::make('password'),
                ]
            );

            KelompokUsaha::firstOrCreate(
                ['user_id' => $userKelompok2->user_id],
                [
                    'kelompok_id'       => 'KLU002',
                    'nama_usaha'        => 'KUPS Hutan Makmur Sejahtera',
                    'jenis_kelompok_binaan' => 'KPS (Kelompok Perhutanan Sosial)',
                    'skema'             => 'HD/HN',
                    'nip_penyuluh'      => '123456789012345678',
                    'lembaga_id'        => 'LBG001',
                    'legalitas_perizinan' => 'Izin Hak Pengelolaan Hutan Desa',
                    'alamat_lengkap'    => 'Jl. Raya Lembaga No. 12, Padang',
                ]
            );
        }
    }
}