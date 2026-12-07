<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'profil-bandara-cakrabhuwana',
                'title' => 'Profil Bandara Cakrabhuwana',
                'excerpt' => 'Profil resmi Bandar Udara Cakrabhuwana Cirebon (CBN / WICD), Kantor UPBU Kelas III Cakrabhuwana.',
                'content' => '<p>[Isi profil lengkap Bandar Udara Cakrabhuwana Cirebon, sejarah singkat, visi & misi, serta spesifikasi runway dan terminal.]</p>',
            ],
            [
                'slug' => 'fasilitas-bandara',
                'title' => 'Fasilitas Bandara',
                'excerpt' => 'Daftar fasilitas sisi udara dan sisi darat di Bandar Udara Cakrabhuwana Cirebon.',
                'content' => '<p>[Isi informasi fasilitas sisi udara dan sisi darat Bandar Udara Cakrabhuwana Cirebon.]</p>',
            ],
            [
                'slug' => 'struktur-organisasi',
                'title' => 'Struktur Organisasi',
                'excerpt' => 'Struktur organisasi Kantor UPBU Kelas III Cakrabhuwana Cirebon.',
                'content' => '<p>[Isi bagan dan penjelasan struktur organisasi Kantor UPBU Kelas III Cakrabhuwana Cirebon.]</p>',
            ],
            [
                'slug' => 'tarif-kebandarudaraan',
                'title' => 'Tarif Kebandarudaraan',
                'excerpt' => 'Informasi tarif jasa kebandarudaraan Bandar Udara Cakrabhuwana Cirebon.',
                'content' => '<p>[Isi dokumen dan rincian tarif jasa kebandarudaraan Bandar Udara Cakrabhuwana Cirebon.]</p>',
            ],
            [
                'slug' => 'standar-pelayanan',
                'title' => 'Standar Pelayanan',
                'excerpt' => 'Standar pelayanan publik Kantor UPBU Kelas III Cakrabhuwana Cirebon.',
                'content' => '<p>[Isi maklumat dan standar pelayanan publik Bandar Udara Cakrabhuwana Cirebon.]</p>',
            ],
            [
                'slug' => 'pengajuan-pas-bandara',
                'title' => 'Pengajuan Pas Bandara',
                'excerpt' => 'Prosedur dan persyaratan pengajuan PAS Bandara Cakrabhuwana Cirebon.',
                'content' => '<p>[Isi alur, persyaratan, dan formulir pengajuan PAS Bandara Cakrabhuwana Cirebon.]</p>',
            ],
            [
                'slug' => 'survey-kepuasan-masyarakat-internal',
                'title' => 'Survey Kepuasan & Hasil Tindak Lanjut',
                'excerpt' => 'Survei Kepuasan Masyarakat (SKM) dan hasil tindak lanjut layanan Bandara Cakrabhuwana.',
                'content' => '<p>[Isi tautan survei kepuasan masyarakat dan laporan hasil tindak lanjut.]</p>',
            ],
            [
                'slug' => 'simadu',
                'title' => 'SIMADU',
                'excerpt' => 'Placeholder halaman layanan pengaduan/informasi terpadu.',
                'content' => '<p>[Placeholder — sesuaikan dengan aplikasi layanan pengaduan atau informasi terpadu Bandara Cakrabhuwana.]</p>',
            ],
            [
                'slug' => 'sp4n-lapor',
                'title' => 'SP4N Lapor',
                'excerpt' => 'Layanan Aspirasi dan Pengaduan Online Rakyat (SP4N-LAPOR!) Bandara Cakrabhuwana.',
                'content' => '<p>[Isi panduan penyampaian aspirasi dan pengaduan melalui kanal SP4N-LAPOR!.]</p>',
            ],
            // Halaman utama & sub-halaman PPID (sesuai PageController::ppid & PPID_MAP)
            [
                'slug' => 'ppid',
                'title' => 'PPID Pelaksana Bandara Cakrabhuwana',
                'excerpt' => 'Pejabat Pengelola Informasi dan Dokumentasi (PPID) Kantor UPBU Kelas III Cakrabhuwana Cirebon.',
                'content' => '<p>[Isi pengantar layanan keterbukaan informasi publik PPID Bandara Cakrabhuwana Cirebon.]</p>',
            ],
            [
                'slug' => 'profile-ppid',
                'title' => 'Profil PPID',
                'excerpt' => 'Profil Pejabat Pengelola Informasi dan Dokumentasi (PPID) Bandara Cakrabhuwana Cirebon.',
                'content' => '<p>[Isi profil PPID Pelaksana Kantor UPBU Kelas III Cakrabhuwana Cirebon.]</p>',
            ],
            [
                'slug' => 'visi-misi-ppid',
                'title' => 'Visi & Misi PPID',
                'excerpt' => 'Visi dan misi layanan keterbukaan informasi publik PPID Bandara Cakrabhuwana.',
                'content' => '<p>[Isi visi dan misi PPID Bandara Cakrabhuwana Cirebon.]</p>',
            ],
            [
                'slug' => 'tugas-dan-fungsi',
                'title' => 'Tugas dan Fungsi PPID',
                'excerpt' => 'Tugas dan fungsi PPID Pelaksana Bandara Cakrabhuwana Cirebon.',
                'content' => '<p>[Isi tugas dan fungsi PPID Bandara Cakrabhuwana Cirebon.]</p>',
            ],
            [
                'slug' => 'struktur-organisasi-ppid-pelaksana-upt',
                'title' => 'Struktur Organisasi PPID',
                'excerpt' => 'Struktur organisasi PPID Pelaksana UPT Bandara Cakrabhuwana Cirebon.',
                'content' => '<p>[Isi bagan struktur organisasi PPID Pelaksana Bandara Cakrabhuwana Cirebon.]</p>',
            ],
            [
                'slug' => 'regulasi',
                'title' => 'Regulasi PPID',
                'excerpt' => 'Dasar hukum dan regulasi keterbukaan informasi publik.',
                'content' => '<p>[Isi daftar regulasi dan dasar hukum keterbukaan informasi publik.]</p>',
            ],
            [
                'slug' => 'maklumat-pelayanan-dan-standar-biaya',
                'title' => 'Maklumat Pelayanan & Standar Biaya PPID',
                'excerpt' => 'Maklumat pelayanan dan standar biaya layanan informasi publik PPID.',
                'content' => '<p>[Isi maklumat pelayanan dan standar biaya layanan informasi publik.]</p>',
            ],
            [
                'slug' => 'informasi-berkala',
                'title' => 'Informasi Berkala',
                'excerpt' => 'Daftar informasi publik yang wajib disediakan dan diumumkan secara berkala.',
                'content' => '<p>[Isi daftar informasi berkala Bandara Cakrabhuwana Cirebon.]</p>',
            ],
            [
                'slug' => 'informasi-setiap-saat',
                'title' => 'Informasi Setiap Saat',
                'excerpt' => 'Daftar informasi publik yang wajib tersedia setiap saat.',
                'content' => '<p>[Isi daftar informasi setiap saat Bandara Cakrabhuwana Cirebon.]</p>',
            ],
            [
                'slug' => 'informasi-serta-merta',
                'title' => 'Informasi Serta Merta',
                'excerpt' => 'Informasi yang dapat mengancam hajat hidup orang banyak dan ketertiban umum.',
                'content' => '<p>[Isi informasi serta merta Bandara Cakrabhuwana Cirebon.]</p>',
            ],
            [
                'slug' => 'prosedur-permohonan-informasi',
                'title' => 'Prosedur Permohonan Informasi',
                'excerpt' => 'Tata cara pengajuan permohonan informasi publik kepada PPID.',
                'content' => '<p>[Isi prosedur permohonan informasi publik PPID Bandara Cakrabhuwana.]</p>',
            ],
            [
                'slug' => 'prosedur-permohonan-keberatan-informasi',
                'title' => 'Prosedur Pengajuan Keberatan',
                'excerpt' => 'Tata cara pengajuan keberatan atas layanan informasi publik.',
                'content' => '<p>[Isi prosedur pengajuan keberatan informasi publik PPID Bandara Cakrabhuwana.]</p>',
            ],
        ];

        foreach ($pages as $data) {
            Page::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'title' => $data['title'],
                    'excerpt' => $data['excerpt'],
                    'content' => $data['content'],
                    'status' => 'published',
                    'published_at' => now(),
                ]
            );
        }
    }
}
