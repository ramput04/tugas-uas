<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\ClubEvent;
use App\Models\Facility;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kemahasiswaan.test'],
            [
                'name' => 'Admin Kemahasiswaan',
                'password' => Hash::make((string) env('SEED_ADMIN_PASSWORD', 'password')),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'editor@kemahasiswaan.test'],
            [
                'name' => 'Editor Kemahasiswaan',
                'password' => Hash::make((string) env('SEED_EDITOR_PASSWORD', 'password')),
                'role' => 'editor',
                'email_verified_at' => now(),
            ]
        );

        $posts = [
            [
                'type' => 'berita',
                'title' => 'Pelepasan Mahasiswa KKN Periode 2026',
                'slug' => 'pelepasan-mahasiswa-kkn-periode-2026',
                'body' => 'Universitas melepas mahasiswa Kuliah Kerja Nyata ke berbagai desa binaan. Kegiatan ini menekankan pengabdian dan kolaborasi dengan masyarakat.',
                'published_at' => now()->subDays(2),
            ],
            [
                'type' => 'berita',
                'title' => 'Mahasiswa Raih Juara Debat Nasional',
                'slug' => 'mahasiswa-raih-juara-debat-nasional',
                'body' => 'Tim debat mahasiswa berhasil meraih juara pertama pada kompetisi tingkat nasional. Prestasi ini menjadi kebanggaan kampus.',
                'published_at' => now()->subDays(5),
            ],
            [
                'type' => 'berita',
                'title' => 'Workshop Kewirausahaan untuk Mahasiswa Baru',
                'slug' => 'workshop-kewirausahaan-untuk-mahasiswa-baru',
                'body' => 'Unit kemahasiswaan menyelenggarakan workshop kewirausahaan untuk membekali mahasiswa dengan keterampilan usaha sejak dini.',
                'published_at' => now()->subDay(),
            ],
            [
                'type' => 'pengumuman',
                'title' => 'Jadwal Pengambilan Jas Almamater',
                'slug' => 'jadwal-pengambilan-jas-almamater',
                'body' => 'Pengambilan jas almamater dilaksanakan pada Senin sampai Jumat pukul 09.00-15.00 di Bagian Kemahasiswaan.',
                'published_at' => now()->subDays(3),
            ],
            [
                'type' => 'pengumuman',
                'title' => 'Pendaftaran Beasiswa Prestasi Dibuka',
                'slug' => 'pendaftaran-beasiswa-prestasi-dibuka',
                'body' => 'Pendaftaran beasiswa prestasi dibuka hingga akhir bulan ini. Mahasiswa dapat mengunggah berkas melalui sistem yang ditentukan.',
                'published_at' => now(),
            ],
            [
                'type' => 'pengumuman',
                'title' => 'Layanan Konseling Mahasiswa Semester Ini',
                'slug' => 'layanan-konseling-mahasiswa-semester-ini',
                'body' => 'Layanan konseling mahasiswa tersedia setiap hari kerja. Silakan membuat janji melalui Bagian Kemahasiswaan.',
                'published_at' => now()->subDays(7),
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(['slug' => $post['slug']], $post);
        }

        $pages = [
            [
                'key' => 'sambutan',
                'title' => 'Sambutan Kepala Bagian Kemahasiswaan',
                'body' => "Selamat datang di Portal Kemahasiswaan.\n\nKami berkomitmen mendampingi mahasiswa dalam pengembangan akademik, organisasi, bakat, dan kepedulian sosial. Melalui portal ini, informasi kegiatan dan layanan kemahasiswaan dapat diakses dengan mudah.",
            ],
            [
                'key' => 'visi-misi',
                'title' => 'Visi dan Misi Kemahasiswaan',
                'body' => "Visi:\nMenjadi unit kemahasiswaan yang unggul dalam pembinaan mahasiswa yang berkarakter, berprestasi, dan berdaya saing.\n\nMisi:\n1. Mendorong prestasi akademik dan nonakademik mahasiswa.\n2. Memfasilitasi kegiatan organisasi dan kepemimpinan.\n3. Menyediakan layanan dukungan kesejahteraan mahasiswa.\n4. Membangun lingkungan kampus yang inklusif dan kolaboratif.",
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['key' => $page['key']], $page);
        }

        $programs = [
            ['name' => 'Sistem Informasi', 'slug' => 'sistem-informasi', 'level' => 'S1', 'description' => 'Program studi yang memadukan teknologi informasi dan kebutuhan bisnis.'],
            ['name' => 'Teknik Informatika', 'slug' => 'teknik-informatika', 'level' => 'S1', 'description' => 'Program studi yang berfokus pada rekayasa perangkat lunak dan komputasi.'],
            ['name' => 'Manajemen', 'slug' => 'manajemen', 'level' => 'S1', 'description' => 'Program studi yang mempelajari pengelolaan organisasi dan sumber daya.'],
            ['name' => 'Akuntansi', 'slug' => 'akuntansi', 'level' => 'S1', 'description' => 'Program studi yang mempelajari pencatatan, pelaporan, dan analisis keuangan.'],
            ['name' => 'Pendidikan Bahasa Inggris', 'slug' => 'pendidikan-bahasa-inggris', 'level' => 'S1', 'description' => 'Program studi yang menyiapkan pendidik bahasa Inggris profesional.'],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(['slug' => $program['slug']], $program);
        }

        $facilities = [
            ['name' => 'Auditorium Kampus', 'slug' => 'auditorium-kampus', 'description' => 'Ruang serbaguna untuk seminar, wisuda, dan kegiatan kemahasiswaan.'],
            ['name' => 'Perpustakaan Pusat', 'slug' => 'perpustakaan-pusat', 'description' => 'Pusat literasi dengan koleksi buku, jurnal, dan ruang baca nyaman.'],
            ['name' => 'Gedung Olahraga', 'slug' => 'gedung-olahraga', 'description' => 'Fasilitas olahraga untuk basket, futsal, dan kegiatan kebugaran.'],
            ['name' => 'Pusat Layanan Mahasiswa', 'slug' => 'pusat-layanan-mahasiswa', 'description' => 'Layanan administrasi, konseling, dan pengembangan karier mahasiswa.'],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['slug' => $facility['slug']], $facility);
        }

        $clubs = [
            ['name' => 'Badan Eksekutif Mahasiswa', 'slug' => 'badan-eksekutif-mahasiswa', 'category' => 'Organisasi', 'description' => 'Lembaga eksekutif mahasiswa yang mengoordinasikan kegiatan ormawa.', 'advisor' => 'Drs. Andi Pratama, M.Pd.', 'contact' => 'bem@kampus.test', 'is_active' => true],
            ['name' => 'UKM Paduan Suara', 'slug' => 'ukm-paduan-suara', 'category' => 'Seni', 'description' => 'Wadah pengembangan bakat vokal dan seni musik paduan suara.', 'advisor' => 'Nina Lestari, M.Sn.', 'contact' => 'paduansuara@kampus.test', 'is_active' => true],
            ['name' => 'UKM Tari Tradisional', 'slug' => 'ukm-tari-tradisional', 'category' => 'Seni', 'description' => 'Komunitas pelestarian dan pertunjukan tari tradisional Nusantara.', 'advisor' => 'Rina Wulandari, M.Sn.', 'contact' => 'tari@kampus.test', 'is_active' => true],
            ['name' => 'UKM Futsal', 'slug' => 'ukm-futsal', 'category' => 'Olahraga', 'description' => 'Unit kegiatan olahraga futsal untuk latihan rutin dan kompetisi.', 'advisor' => 'Budi Santoso, S.Or.', 'contact' => 'futsal@kampus.test', 'is_active' => true],
            ['name' => 'UKM Kewirausahaan', 'slug' => 'ukm-kewirausahaan', 'category' => 'Akademik', 'description' => 'Komunitas belajar bisnis, produk kreatif, dan pengembangan usaha mahasiswa.', 'advisor' => 'Sari Dewi, M.M.', 'contact' => 'wirausaha@kampus.test', 'is_active' => true],
            ['name' => 'UKM Kerohanian Islam', 'slug' => 'ukm-kerohanian-islam', 'category' => 'Kerohanian', 'description' => 'Pembinaan keagamaan dan kegiatan sosial berbasis nilai-nilai Islam.', 'advisor' => 'Ustadz Ahmad Fauzi, M.Ag.', 'contact' => 'rohis@kampus.test', 'is_active' => true],
        ];

        foreach ($clubs as $clubData) {
            $club = Club::updateOrCreate(['slug' => $clubData['slug']], $clubData);

            $events = [
                [
                    'title' => 'Latihan Rutin ' . $club->name,
                    'slug' => 'latihan-rutin-' . $club->slug,
                    'description' => 'Agenda latihan rutin untuk anggota ' . $club->name . '.',
                    'location' => 'Kampus Utama',
                    'starts_at' => now()->addDays(7)->setTime(15, 0),
                    'ends_at' => now()->addDays(7)->setTime(17, 0),
                ],
                [
                    'title' => 'Pertemuan Koordinasi ' . $club->name,
                    'slug' => 'pertemuan-koordinasi-' . $club->slug,
                    'description' => 'Pertemuan koordinasi pengurus dan anggota ' . $club->name . '.',
                    'location' => 'Ruang Kegiatan Mahasiswa',
                    'starts_at' => now()->subDays(10)->setTime(9, 0),
                    'ends_at' => now()->subDays(10)->setTime(11, 0),
                ],
            ];

            foreach ($events as $event) {
                ClubEvent::updateOrCreate(
                    ['slug' => $event['slug']],
                    array_merge($event, ['club_id' => $club->id])
                );
            }
        }
    }
}
