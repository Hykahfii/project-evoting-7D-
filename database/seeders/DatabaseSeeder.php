<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\Package;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Vote;
use App\Models\VoterToken;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Paket Langganan (Paket A & Paket B)
        $paketA = Package::updateOrCreate(
            ['slug' => 'paket-a'],
            [
                'name' => 'Paket A — Basic',
                'tagline' => 'Cocok untuk pemilihan skala kecil atau uji coba',
                'description' => 'Paket dasar E-Voting OSIS dengan kuota 10 pemilih (token 1x pakai) dan maksimal 4 pasangan calon. Dilengkapi token panitia berkali-kali pakai dan pantauan hasil real-time eksklusif panitia.',
                'price' => 50000,
                'max_voters' => 10,
                'max_candidates' => 4,
                'features' => [
                    'Maksimal 10 Pemilih (Token Peserta 1x Pakai)',
                    'Maksimal 4 Pasangan Calon (Paslon)',
                    '1 Token Panitia (Akses Pratinjau Berkali-kali)',
                    'Bilik Suara Digital Terenkripsi & Anti Double Vote',
                    'Hasil Real-Time Khusus Panitia (Peserta Terkunci)',
                    'Upgrade mudah ke Paket B kapan saja',
                ],
                'is_featured' => false,
                'is_active' => true,
            ]
        );

        Package::updateOrCreate(
            ['slug' => 'paket-b'],
            [
                'name' => 'Paket B — Pro',
                'tagline' => 'Kapasitas 2x lebih besar untuk pemilihan lengkap',
                'description' => 'Paket lanjutan untuk sekolah dengan kandidat dan pemilih lebih banyak. Menyediakan kuota 20 pemilih (token 1x pakai) serta kapasitas hingga 6 pasangan calon.',
                'price' => 100000,
                'max_voters' => 20,
                'max_candidates' => 6,
                'features' => [
                    'Maksimal 20 Pemilih (Token Peserta 1x Pakai)',
                    'Maksimal 6 Pasangan Calon (Paslon)',
                    '1 Token Panitia (Akses Pratinjau Berkali-kali)',
                    'Bilik Suara Digital Terenkripsi & Anti Double Vote',
                    'Hasil Real-Time Khusus Panitia (Peserta Terkunci)',
                    'Prioritas verifikasi pembayaran QRIS & dukungan penuh',
                ],
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        // 2. Akun Demo (Super Admin, Panitia Aktif Paket A, Panitia Baru)
        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@evoting.id'],
            [
                'name' => 'Super Admin E-Voting',
                'password' => Hash::make('password'),
                'role' => 'superadmin',
                'school_name' => 'Platform E-Voting OSIS',
            ]
        );

        $panitiaAktif = User::updateOrCreate(
            ['email' => 'panitia@osis.sch.id'],
            [
                'name' => 'Panitia OSIS SMA Nusantara',
                'password' => Hash::make('password'),
                'role' => 'panitia',
                'school_name' => 'SMA Nusantara',
            ]
        );

        User::updateOrCreate(
            ['email' => 'panitiabaru@osis.sch.id'],
            [
                'name' => 'Panitia SMA Harapan Bangsa',
                'password' => Hash::make('password'),
                'role' => 'panitia',
                'school_name' => 'SMA Harapan Bangsa',
            ]
        );

        // 3. Transaksi QRIS Lunas untuk Panitia Aktif (Paket A)
        $tx = Transaction::updateOrCreate(
            ['invoice_code' => 'INV-EVOTING-2026001'],
            [
                'user_id' => $panitiaAktif->id,
                'package_id' => $paketA->id,
                'school_name' => 'SMA Nusantara',
                'election_title' => 'Pemilihan Kepengurusan OSIS 2026',
                'amount' => $paketA->price,
                'payment_method' => 'QRIS',
                'status' => 'paid',
                'paid_at' => now()->subDays(2),
                'verified_by' => $superAdmin->id,
                'notes' => 'Pembayaran QRIS Paket A terverifikasi.',
            ]
        );

        // 4. Event Pemilihan Aktif SMA Nusantara (Terkunci di Paket A)
        $election = Election::updateOrCreate(
            ['slug' => 'osis-sma-nusantara-2026'],
            [
                'user_id' => $panitiaAktif->id,
                'package_id' => $paketA->id,
                'transaction_id' => $tx->id,
                'title' => 'Pemilihan Kepengurusan OSIS 2026',
                'school_name' => 'SMA Nusantara',
                'period' => '2026/2027',
                'location' => 'SMA Nusantara',
                'start_time' => '2026-12-15 07:00:00',
                'end_time' => '2026-12-18 23:59:59',
                'panitia_token' => 'PANITIA-OSIS2026',
                'is_active' => true,
                'is_result_published' => false,
            ]
        );

        // 5. 4 Paslon SMA Nusantara (Sesuai kuota Paket A: maks 4 Paslon)
        $paslonData = [
            [
                'number' => '01',
                'chairman_name' => 'Ahmad Fauzi',
                'chairman_class' => 'XI IPA 1',
                'chairman_photo' => 'paslon1.jpg',
                'vice_name' => 'Siti Rahma',
                'vice_class' => 'XI IPS 2',
                'vice_photo' => 'paslon5.jpg',
                'motto' => 'OSIS Bergerak, Prestasi Meningkat',
                'vision' => 'Mewujudkan OSIS SMA Nusantara yang progresif, kolaboratif, dan menjadi wadah utama pengembangan prestasi akademik maupun non-akademik siswa.',
                'mission' => [
                    'Mengoptimalkan program ekstrakurikuler berbasis minat dan bakat siswa.',
                    'Menghadirkan kotak aspirasi digital yang transparan dan responsif.',
                    'Menggelar pekan kreativitas, literasi, dan olahraga antar kelas setiap semester.',
                ],
                'program_kerja' => [
                    'Nusantara Student Cup & Festival Seni Tahunan',
                    'Portal Aspirasi Siswa Terbuka Berbasis Web',
                    'Klinik Belajar & Tryout UTBK Bersama Alumni',
                ],
                'chairman_experience' => [
                    'Sekretaris Bidang Akademik OSIS 2025/2026',
                    'Ketua Panitia Classmeeting Semester Genap 2025',
                ],
                'vice_experience' => [
                    'Bendahara Ekstrakurikuler KIR SMA Nusantara',
                    'Koordinator Sie Acara MPLS 2025',
                ],
            ],
            [
                'number' => '02',
                'chairman_name' => 'Budi Santoso',
                'chairman_class' => 'XI IPA 3',
                'chairman_photo' => 'paslon2.jpg',
                'vice_name' => 'Dewa Gede',
                'vice_class' => 'XI Bahasa',
                'vice_photo' => 'paslon6.jpg',
                'motto' => 'Inovasi Digital, Sekolah Ramah & Peduli',
                'vision' => 'Membangun ekosistem SMA Nusantara yang inklusif, ramah lingkungan, serta adaptif terhadap perkembangan teknologi digital dan literasi modern.',
                'mission' => [
                    'Mendorong digitalisasi informasi kegiatan sekolah dan mading online OSIS.',
                    'Menginisiasi gerakan Jumat Bersih dan Bank Sampah Sekolah.',
                    'Memperkuat solidaritas antar angkatan melalui program mentoring kakak asuh.',
                ],
                'program_kerja' => [
                    'E-Mading & Kalender Kegiatan OSIS Terintegrasi',
                    'Gerakan Eco-School & Bank Sampah Kelas',
                    'Workshop Konten Kreatif & Coding Dasar Siswa',
                ],
                'chairman_experience' => [
                    'Ketua Tim IT & Dokumentasi OSIS 2025/2026',
                    'Juara 2 Lomba Karya Tulis Ilmiah Tingkat Kota',
                ],
                'vice_experience' => [
                    'Ketua Klub Jurnalistik & Fotografi Sekolah',
                    'Anggota Divisi Humas MPK 2025',
                ],
            ],
            [
                'number' => '03',
                'chairman_name' => 'Chandra Wijaya',
                'chairman_class' => 'XI IPS 1',
                'chairman_photo' => 'paslon3.jpg',
                'vice_name' => 'Devano Danendra',
                'vice_class' => 'XI IPA 2',
                'vice_photo' => 'paslon7.jpg',
                'motto' => 'Berakhlak, Disiplin, dan Berdaya Saing',
                'vision' => 'Menjadikan OSIS sebagai teladan kedisiplinan, karakter mulia, dan penggerak kegiatan sosial serta kewirausahaan muda di SMA Nusantara.',
                'mission' => [
                    'Menyelenggarakan kegiatan bakti sosial dan penggalangan kepedulian siswa.',
                    'Membuka bazar kewirausahaan siswa pada setiap agenda besar sekolah.',
                    'Meningkatkan koordinasi rutin antara pengurus OSIS, MPK, dan seluruh ketua kelas.',
                ],
                'program_kerja' => [
                    'Nusantara Young Entrepreneur Market Day',
                    'Forum Ketua Kelas Bulanan Bersama OSIS & MPK',
                    'Program Peduli Sosial & Donor Darah Remaja',
                ],
                'chairman_experience' => [
                    'Ketua Seksi Kewirausahaan OSIS 2025/2026',
                    'Kapten Tim Basket SMA Nusantara',
                ],
                'vice_experience' => [
                    'Komandan Paskibra Sekolah 2025',
                    'Koordinator Lapangan Upacara Hari Besar',
                ],
            ],
            [
                'number' => '04',
                'chairman_name' => 'Gofar Hilman',
                'chairman_class' => 'XI Bahasa',
                'chairman_photo' => 'paslon4.jpg',
                'vice_name' => 'Larasati',
                'vice_class' => 'XI IPS 2',
                'vice_photo' => 'paslon8.jpg',
                'motto' => 'Kreatif Berkarya, Harmonis Bersama',
                'vision' => 'Menciptakan lingkungan belajar yang inspiratif melalui penguatan seni, budaya literasi, dan kolaborasi aktif seluruh warga SMA Nusantara.',
                'mission' => [
                    'Menghidupkan ruang ekspresi seni, musik, dan literasi siswa secara berkala.',
                    'Membangun komunikasi terbuka antara siswa, guru, dan seluruh organisasi sekolah.',
                    'Mendorong partisipasi siswa dalam kompetisi tingkat daerah hingga nasional.',
                ],
                'program_kerja' => [
                    'Panggung Ekspresi & Pentas Seni Akhir Semester',
                    'Pojok Baca Digital & Klub Debat Bahasa',
                    'Podcast Suara Siswa SMA Nusantara',
                ],
                'chairman_experience' => [
                    'Ketua Ekstrakurikuler Teater & Seni Musik',
                    'MC Utama Pentas Seni SMA Nusantara 2025',
                ],
                'vice_experience' => [
                    'Sekretaris MPK SMA Nusantara 2025/2026',
                    'Finalis Duta Literasi Pelajar 2025',
                ],
            ],
        ];

        $candidates = [];
        foreach ($paslonData as $item) {
            $candidates[$item['number']] = Candidate::updateOrCreate(
                [
                    'election_id' => $election->id,
                    'number' => $item['number'],
                ],
                $item
            );
        }

        // 6. 10 Token Peserta (Kuota Paket A = 10 pemilih)
        // OSIS-001 s.d. OSIS-005: BELUM DIPAKAI (siap diuji coba langsung!)
        // OSIS-006 s.d. OSIS-010: SUDAH DIPAKAI (untuk demo hasil real-time Panitia)
        $tokensData = [
            ['token' => 'OSIS-001', 'student_name' => 'Al Fath Maulana Kahfi', 'kelas' => 'X IPA 1', 'vote_for' => null],
            ['token' => 'OSIS-002', 'student_name' => 'Anis Sufilah', 'kelas' => 'X IPA 2', 'vote_for' => null],
            ['token' => 'OSIS-003', 'student_name' => 'Rizky Harditya Putra', 'kelas' => 'X IPS 1', 'vote_for' => null],
            ['token' => 'OSIS-004', 'student_name' => 'Aulia Rahmawati', 'kelas' => 'XI IPA 1', 'vote_for' => null],
            ['token' => 'OSIS-005', 'student_name' => 'Fajar Nugroho', 'kelas' => 'XI IPS 2', 'vote_for' => null],
            ['token' => 'OSIS-006', 'student_name' => 'Intan Permata', 'kelas' => 'XII IPA 1', 'vote_for' => '01'],
            ['token' => 'OSIS-007', 'student_name' => 'Bayu Setiawan', 'kelas' => 'XII IPA 2', 'vote_for' => '01'],
            ['token' => 'OSIS-008', 'student_name' => 'Citra Lestari', 'kelas' => 'XII IPS 1', 'vote_for' => '02'],
            ['token' => 'OSIS-009', 'student_name' => 'Rizky Ramadhan', 'kelas' => 'XII IPS 2', 'vote_for' => '03'],
            ['token' => 'OSIS-010', 'student_name' => 'Salma Khairunnisa', 'kelas' => 'XII Bahasa', 'vote_for' => '04'],
        ];

        foreach ($tokensData as $idx => $t) {
            $hasVoted = $t['vote_for'] !== null;
            $voterToken = VoterToken::updateOrCreate(
                ['token' => $t['token']],
                [
                    'election_id' => $election->id,
                    'student_name' => $t['student_name'],
                    'kelas' => $t['kelas'],
                    'is_used' => $hasVoted,
                    'used_at' => $hasVoted ? now()->subHours(10 - $idx) : null,
                ]
            );

            if ($hasVoted && isset($candidates[$t['vote_for']])) {
                Vote::updateOrCreate(
                    [
                        'election_id' => $election->id,
                        'voter_token_id' => $voterToken->id,
                    ],
                    [
                        'candidate_id' => $candidates[$t['vote_for']]->id,
                        'voted_at' => now()->subHours(10 - $idx),
                    ]
                );
            }
        }
    }
}
