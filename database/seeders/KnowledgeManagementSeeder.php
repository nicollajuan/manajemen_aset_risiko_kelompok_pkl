<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KnowledgeManagementSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Register Aset Pengetahuan
        DB::table('knowledge_assets')->insert([
            [
                'kode_aset_km' => 'AP-001',
                'nama_aset_pengetahuan' => 'SOP Penanganan Insiden Keamanan Siber',
                'jenis_pengetahuan' => 'Explicit',
                'kategori_pengetahuan' => 'Keamanan Informasi',
                'deskripsi_ringkas' => 'Prosedur standar penanganan, eskalasi, dan pemulihan insiden keamanan informasi.',
                'unit_pemilik' => 'Subbagian TIK',
                'media_format' => 'PDF / Dokumen Digital',
                'lokasi_link_repositori' => 'https://drive.google.com/sop-siber',
                'tingkat_aksesibilitas' => 'Internal',
                'tanggal_pembaruan' => '2026-01-15',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'kode_aset_km' => 'AP-002',
                'nama_aset_pengetahuan' => 'Pedoman Standardisasi Coding & Framework Aplikasi',
                'jenis_pengetahuan' => 'Explicit',
                'kategori_pengetahuan' => 'Pengembang Aplikasi',
                'deskripsi_ringkas' => 'Acuan arsitektur, struktur koding, dan keamanan penulisan kode program.',
                'unit_pemilik' => 'Seksi Aplikasi',
                'media_format' => 'PDF / Wiki Repository',
                'lokasi_link_repositori' => 'https://github.com/org/wiki-guidelines',
                'tingkat_aksesibilitas' => 'Terbatas (Developer)',
                'tanggal_pembaruan' => '2026-02-01',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'kode_aset_km' => 'AP-003',
                'nama_aset_pengetahuan' => 'Keahlian Troubleshooting & Optimization Network Routing',
                'jenis_pengetahuan' => 'Tacit',
                'kategori_pengetahuan' => 'Infrastruktur Jaringan',
                'deskripsi_ringkas' => 'Pemahaman mendalam dan pengalaman praktis analisis lalu lintas jaringan dan routing.',
                'unit_pemilik' => 'Seksi Jaringan',
                'media_format' => 'Sesi Mentoring / Video',
                'lokasi_link_repositori' => 'Internal Server Drive',
                'tingkat_aksesibilitas' => 'Internal TIK',
                'tanggal_pembaruan' => '2026-02-10',
                'created_at' => now(), 'updated_at' => now()
            ]
        ]);

        // 2. Seed Peta Keahlian Pegawai
        DB::table('knowledge_expertises')->insert([
            [
                'nip_id_pegawai' => '199501012024011001',
                'nama_pegawai' => 'Ahmad Fauzi, S.Kom.',
                'jabatan_unit_kerja' => 'Analis Jaringan - Subbag TIK',
                'keahlian_spesifik' => 'Network Security, Configuration Cisco & MikroTik, Routing Protocols',
                'sertifikasi_lisensi' => 'CCNA, MTCNA',
                'peran_km' => 'Mentor / SME',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nip_id_pegawai' => '199803152024011002',
                'nama_pegawai' => 'Budi Santoso, S.T.',
                'jabatan_unit_kerja' => 'Pengembang Aplikasi - Seksi Aplikasi',
                'keahlian_spesifik' => 'Full-Stack Web Development, PHP/Laravel, RESTful API, MySQL',
                'sertifikasi_lisensi' => 'Certified Laravel Developer',
                'peran_km' => 'Kontributor Utama',
                'created_at' => now(), 'updated_at' => now()
            ]
        ]);

        // 3. Seed Log Sharing Knowledge
        DB::table('knowledge_sharings')->insert([
            [
                'kode_kegiatan' => 'KKM-001',
                'tanggal_pelaksanaan' => '2026-02-15',
                'nama_kegiatan' => 'Sesi Sharing TIK Seri #1',
                'materi_topik' => 'Best Practice Security Awareness & Code Review',
                'narasumber' => 'Budi Santoso, S.T.',
                'jumlah_peserta' => 18,
                'link_bukti_dukung' => 'https://drive.google.com/notulen-kkm001',
                'created_at' => now(), 'updated_at' => now()
            ]
        ]);
    }
}