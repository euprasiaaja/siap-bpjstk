<?php

return [
    // Daftar program BPJS Ketenagakerjaan (TODO: isi dari sumber resmi jika sudah disetujui)
    'program' => [],

    // Daftar pengumuman resmi (TODO: isi judul, tanggal, ringkasan bila sudah ada)
    'pengumuman' => [],

    // Pintasan layanan pada beranda portal (tautan akun diselesaikan dinamis oleh controller)
    'pintasan' => [
        [
            'judul' => 'Reservasi Antrean',
            'deskripsi' => 'Pilih jenis layanan dan jadwal kunjungan untuk memperoleh nomor antrean serta QR Code.',
            'ikon' => 'calendar-check',
            'target_type' => 'peserta_route',
            'route' => 'peserta.antrean.create',
        ],
        [
            'judul' => 'Buat Pengaduan',
            'deskripsi' => 'Sampaikan pengaduan layanan secara daring beserta bukti pendukung untuk ditindaklanjuti.',
            'ikon' => 'file-plus-2',
            'target_type' => 'peserta_route',
            'route' => 'peserta.pengaduan.create',
        ],
        [
            'judul' => 'Lacak Pengaduan',
            'deskripsi' => 'Pantau status verifikasi dan tanggapan petugas melalui akun peserta Anda.',
            'ikon' => 'search-check',
            'target_type' => 'peserta_route',
            'route' => 'peserta.pengaduan.index',
        ],
        [
            'judul' => 'Alur Pelayanan',
            'deskripsi' => 'Pelajari tahapan pengajuan pengaduan dan reservasi antrean kunjungan kantor.',
            'ikon' => 'list-ordered',
            'target_type' => 'anchor',
            'anchor' => 'alur-pelayanan',
        ],
        [
            'judul' => 'Program BPJS',
            'deskripsi' => 'Lihat informasi program jaminan sosial ketenagakerjaan dan tautan portal resmi.',
            'ikon' => 'shield-check',
            'target_type' => 'route',
            'route' => 'portal.program',
        ],
        [
            'judul' => 'Pengumuman',
            'deskripsi' => 'Baca pembaruan informasi serta pemberitahuan resmi layanan kantor cabang.',
            'ikon' => 'megaphone',
            'target_type' => 'route',
            'route' => 'portal.pengumuman',
        ],
        [
            'judul' => 'Lokasi Kantor',
            'deskripsi' => 'Temukan alamat lengkap, jam operasional, dan petunjuk arah menuju kantor cabang.',
            'ikon' => 'map-pin',
            'target_type' => 'anchor',
            'anchor' => 'lokasi',
        ],
        [
            'judul' => 'FAQ',
            'deskripsi' => 'Temukan jawaban atas pertanyaan yang sering diajukan seputar SIAP BPJSTK.',
            'ikon' => 'help-circle',
            'target_type' => 'anchor',
            'anchor' => 'faq',
        ],
    ],

    // Alur pelayanan (masing-masing 4 langkah bernomor)
    'alur' => [
        'pengaduan' => [
            [
                'judul' => 'Masuk atau Daftar Akun',
                'deskripsi' => 'Masuk menggunakan akun peserta SIAP BPJSTK atau lakukan pendaftaran akun baru.',
            ],
            [
                'judul' => 'Lengkapi Formulir Pengaduan',
                'deskripsi' => 'Pilih kategori pengaduan, tulis kronologi keluhan, dan unggah bukti pendukung.',
            ],
            [
                'judul' => 'Verifikasi dan Penugasan',
                'deskripsi' => 'Sistem menerbitkan nomor tiket dan admin menugaskan petugas untuk memproses laporan.',
            ],
            [
                'judul' => 'Pantau Status dan Tanggapan',
                'deskripsi' => 'Lihat riwayat pembaruan status serta tanggapan petugas langsung di dashboard peserta.',
            ],
        ],
        'antrean' => [
            [
                'judul' => 'Login ke Portal Peserta',
                'deskripsi' => 'Masuk ke akun peserta Anda untuk membuka fitur reservasi antrean online.',
            ],
            [
                'judul' => 'Pilih Layanan dan Jadwal',
                'deskripsi' => 'Tentukan jenis layanan, tanggal kunjungan, dan sesi waktu dengan kuota yang masih tersedia.',
            ],
            [
                'judul' => 'Dapatkan Nomor dan QR Code',
                'deskripsi' => 'Sistem menerbitkan tiket antrean dengan nomor urut, QR Code, dan estimasi waktu layanan.',
            ],
            [
                'judul' => 'Validasi QR Code di Kantor',
                'deskripsi' => 'Kunjungi kantor cabang sesuai jadwal dan tunjukkan QR Code kepada petugas loket.',
            ],
        ],
    ],

    // Galeri Kantor & Ruang Pelayanan (hanya foto nyata yang terverifikasi)
    'galeri' => [
        [
            'judul' => 'Gedung Kantor Cabang Medan Kota',
            'deskripsi' => 'Tampak depan gedung pelayanan BPJS Ketenagakerjaan Cabang Medan Kota.',
            'kategori' => 'Eksterior Kantor',
            'path' => 'images/kantor/gedung-medan-kota.jpg',
            'width' => 1024,
            'height' => 644,
            'alt' => 'Gedung Kantor BPJS Ketenagakerjaan Cabang Medan Kota',
        ],
        [
            'judul' => 'Ruang Pelayanan Terpadu',
            'deskripsi' => 'Area pelayanan terpadu yang menyatukan ruang tunggu nyaman bagi peserta, layanan informasi dan customer service, serta loket pelayanan.',
            'kategori' => 'Ruang Pelayanan',
            'path' => 'images/kantor/ruang-pelayanan.jpg',
            'width' => 1024,
            'height' => 644,
            'alt' => 'Suasana ruang pelayanan peserta, area customer service, ruang tunggu, dan loket BPJS Ketenagakerjaan Cabang Medan Kota',
        ],
    ],
];
