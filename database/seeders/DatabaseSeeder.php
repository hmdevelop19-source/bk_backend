<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\CounselingSession;
use App\Models\CaseRecord;
use App\Models\Schedule;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Sample Students
        $students = [
            ['id' => 1, 'nama' => 'Ahmad Fauzi', 'nis' => '2024001', 'kelas' => 'XI IPA 2', 'jk' => 'L', 'status' => 'Aktif', 'hp' => '081234567890', 'alamat' => 'Jl. Merdeka No. 12, Jakarta'],
            ['id' => 2, 'nama' => 'Siti Rahma', 'nis' => '2024002', 'kelas' => 'X IPS 1', 'jk' => 'P', 'status' => 'Aktif', 'hp' => '082345678901', 'alamat' => 'Jl. Sudirman No. 45, Jakarta'],
            ['id' => 3, 'nama' => 'Budi Santoso', 'nis' => '2024003', 'kelas' => 'XII IPA 1', 'jk' => 'L', 'status' => 'Aktif', 'hp' => '083456789012', 'alamat' => 'Jl. Gatot Subroto No. 7, Jakarta'],
            ['id' => 4, 'nama' => 'Dewi Lestari', 'nis' => '2024004', 'kelas' => 'XI IPS 3', 'jk' => 'P', 'status' => 'Perhatian', 'hp' => '084567890123', 'alamat' => 'Jl. Thamrin No. 3, Jakarta'],
            ['id' => 5, 'nama' => 'Riko Prasetyo', 'nis' => '2024005', 'kelas' => 'X IPA 1', 'jk' => 'L', 'status' => 'Aktif', 'hp' => '085678901234', 'alamat' => 'Jl. Kebon Sirih No. 20, Jakarta'],
        ];

        foreach ($students as $s) {
            Student::create($s);
        }

        // Sample Sessions
        CounselingSession::create(['student_id' => 1, 'tanggal' => '2026-05-11', 'topik' => 'Masalah Belajar', 'jenis' => 'Individu', 'status' => 'Selesai', 'durasi' => '45 mnt', 'signature' => true]);
        CounselingSession::create(['student_id' => 2, 'tanggal' => '2026-05-11', 'topik' => 'Karir & Studi Lanjut', 'jenis' => 'Individu', 'status' => 'Proses', 'durasi' => '30 mnt', 'signature' => false]);
        CounselingSession::create(['student_id' => 4, 'tanggal' => '2026-05-12', 'topik' => 'Pribadi & Keluarga', 'jenis' => 'Individu', 'status' => 'Terjadwal', 'durasi' => '-', 'signature' => false]);

        // Sample Cases
        CaseRecord::create(['student_id' => 1, 'kasus' => 'Sering membolos (Alpa > 3x)', 'poin' => 20, 'status' => 'Selesai', 'visit' => true, 'date' => '2026-05-11']);
        CaseRecord::create(['student_id' => 3, 'kasus' => 'Berkelahi di lingkungan sekolah', 'poin' => 50, 'status' => 'Proses', 'visit' => false, 'date' => '2026-05-10']);

        // Sample Schedules
        Schedule::create(['class_name' => 'XI IPA 2', 'topic' => 'Strategi Sukses Ujian', 'time' => 'Senin, 08:00', 'status' => 'Selesai', 'attended' => 32, 'total' => 34]);
        Schedule::create(['class_name' => 'X IPS 1', 'topic' => 'Bahaya Bullying', 'time' => 'Selasa, 10:30', 'status' => 'Berlangsung', 'attended' => 0, 'total' => 36]);
    }
}
