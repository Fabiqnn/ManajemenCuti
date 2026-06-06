<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserAndCutiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('TRUNCATE TABLE table_pengajuan_cuti RESTART IDENTITY CASCADE;');
        DB::statement('TRUNCATE TABLE table_user RESTART IDENTITY CASCADE;');

        $adminId = DB::table('table_user')->insertGetId([
            'username' => 'admin_cuti',
            'email' => 'admin@cuti.com',
            'password' => Hash::make('password'),
            'provider' => 'password',
            'role' => 'admin',
            'jatah_cuti' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Seed Employee (Karyawan)
        $employeeId = DB::table('table_user')->insertGetId([
            'username' => 'budi_employee',
            'email' => 'budi@cuti.com',
            'password' => Hash::make('password'),
            'provider' => 'password',
            'role' => 'employee',
            'jatah_cuti' => 12,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Seed Pengajuan Cuti (Pending)
        DB::table('table_pengajuan_cuti')->insert([
            'id_pelapor' => $employeeId,
            'status' => 'pending',
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(7)->toDateString(),
            'reason' => 'Acara pernikahan keluarga di luar kota',
            'file_path' => 'attachments/bukti_undangan.pdf',
            'id_admin' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Seed Pengajuan Cuti (Approved)
        DB::table('table_pengajuan_cuti')->insert([
            'id_pelapor' => $employeeId,
            'status' => 'approved',
            'start_date' => now()->subDays(10)->toDateString(),
            'end_date' => now()->subDays(8)->toDateString(),
            'reason' => 'Sakit demam dan perlu istirahat total',
            'file_path' => 'attachments/surat_sakit.jpg',
            'id_admin' => $adminId,
            'admin_reason' => 'Disetujui karena melampirkan surat sakit dokter yang valid.',
            'created_at' => now()->subDays(12),
            'updated_at' => now()->subDays(8),
        ]);
    }
}
