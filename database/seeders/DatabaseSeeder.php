<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profile;
use App\Models\Setting;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Administrator Utama
        User::updateOrCreate(
            ['email' => 'admin@sman5haltim.sch.id'],
            [
                'name' => 'Administrator SMAN 5 Haltim',
                'password' => Hash::make('admin123'),
            ]
        );

        // 2. Data Profil Awal Sekolah
        Profile::updateOrCreate(
            ['id' => 1],
            [
                'nama_sekolah' => 'SMA Negeri 5 Halmahera Timur',
                'npsn' => '60726543',
                'akreditasi' => 'B',
                'kepala_sekolah' => 'Kepala Sekolah SMAN 5 Haltim, S.Pd., M.Pd.',
                'sambutan_kepsek' => 'Assalamu’alaikum Warahmatullahi Wabarakatuh. Selamat datang di website resmi SMA Negeri 5 Halmahera Timur. Website ini hadir sebagai media informasi, transparansi, dan komunikasi antara sekolah, siswa, orang tua, serta masyarakat luas.',
                'sejarah' => 'SMA Negeri 5 Halmahera Timur didirikan untuk memperluas akses pendidikan menengah atas yang berkualitas bagi generasi muda di Kabupaten Halmahera Timur, Provinsi Maluku Utara.',
                'visi' => 'Terwujudnya peserta didik yang beriman, bertakwa, berakhlak mulia, cerdas, terampil, dan berdaya saing global dengan menjunjung tinggi nilai kearifan lokal.',
                'misi' => "1. Menanamkan nilai-nilai keimanan dan ketakwaan kepada Tuhan Yang Maha Esa.\n2. Melaksanakan pembelajaran aktif, inovatif, kreatif, dan menyenangkan.\n3. Mengembangkan potensi akademik dan non-akademik peserta didik.\n4. Mewujudkan lingkungan sekolah yang bersih, sehat, aman, dan nyaman.",
                'alamat' => 'Kabupaten Halmahera Timur, Provinsi Maluku Utara',
                'telepon' => '(0924) 000000',
                'email' => 'info@sman5haltim.sch.id',
                'google_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d510599.1396191848!2d128.0815!3d1.1825!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x329c716670000001%3A0x1!2sKabupaten%20Halmahera%20Timur%2C%20Maluku%20Utara!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid',
            ]
        );

        // 3. Pengaturan Website Awal
        Setting::updateOrCreate(
            ['id' => 1],
            [
                'nama_website' => 'SMA Negeri 5 Halmahera Timur',
                'slogan' => 'Unggul dalam Prestasi, Luhur dalam Budi Pekerti',
                'footer_text' => '© 2026 SMA Negeri 5 Halmahera Timur. Hak Cipta Dilindungi Undang-Undang.',
            ]
        );

        // 4. Tahun Ajaran Aktif Awal
        TahunAjaran::updateOrCreate(
            ['tahun' => '2026/2027', 'semester' => 'Ganjil'],
            ['is_aktif' => true]
        );
    }
}