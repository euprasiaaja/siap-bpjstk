<?php

return [
    'nama' => 'BPJS Ketenagakerjaan Cabang Medan Kota',
    'aplikasi' => 'SIAP BPJSTK',
    'subjudul_aplikasi' => 'Sistem Informasi Antrean dan Pengaduan BPJS Ketenagakerjaan Cabang Medan Kota',

    'alamat' => 'Jl. Kapten Patimura No. 334, Darat, Kec. Medan Baru, Kota Medan, Sumatera Utara 20153',

    // Data kontak yang sudah dikonfirmasi. Nilai null (TODO) tidak ditampilkan di UI.
    'telepon' => '(061) 4563158 / 4155674',
    'telepon_href' => 'tel:+62614563158',
    'whatsapp' => null, // TODO: isi nomor WhatsApp resmi layanan cabang jika tersedia
    'whatsapp_href' => null, // TODO: tautan https://wa.me/... jika nomor WhatsApp tersedia
    'email' => null, // TODO: isi alamat email resmi kantor cabang jika tersedia
    'contact_center' => null, // TODO: isi nomor Contact Center resmi apabila dikonfirmasi untuk ditampilkan

    // Lokasi & Peta
    'koordinat' => null, // TODO: [lat, lng] resmi yang terverifikasi jika ingin dipakai khusus
    'maps_embed_url' => 'https://maps.google.com/maps?q=BPJS+Ketenagakerjaan+Kantor+Cabang+Medan+Kota+Jl.+Kapten+Patimura+No.+334+Medan&hl=id&z=16&output=embed',
    'maps_link' => 'https://www.google.com/maps/search/?api=1&query=BPJS+Ketenagakerjaan+Kantor+Cabang+Medan+Kota+Jl.+Kapten+Patimura+No.+334+Medan',
    'maps_directions_url' => 'https://www.google.com/maps/dir/?api=1&destination=BPJS+Ketenagakerjaan+Kantor+Cabang+Medan+Kota+Jl.+Kapten+Patimura+No.+334+Medan',

    // Situs resmi
    'situs_resmi' => 'https://www.bpjsketenagakerjaan.go.id',

    // Jam operasional (diturunkan dari data kantor pada config/siap.php; detail jam istirahat/khusus tetap dapat diperbarui)
    'jam_operasional_ringkas' => 'Senin – Jumat: 08.00 – 17.00 WIB',
    'catatan_jam_kerja' => null, // TODO: catatan jam istirahat atau penyesuaian khusus hari Jumat jika berbeda
    'jam_operasional_per_hari' => [
        1 => ['hari' => 'Senin', 'buka' => '08:00', 'tutup' => '17:00', 'jam' => '08.00 – 17.00 WIB', 'operasional' => true],
        2 => ['hari' => 'Selasa', 'buka' => '08:00', 'tutup' => '17:00', 'jam' => '08.00 – 17.00 WIB', 'operasional' => true],
        3 => ['hari' => 'Rabu', 'buka' => '08:00', 'tutup' => '17:00', 'jam' => '08.00 – 17.00 WIB', 'operasional' => true],
        4 => ['hari' => 'Kamis', 'buka' => '08:00', 'tutup' => '17:00', 'jam' => '08.00 – 17.00 WIB', 'operasional' => true],
        5 => ['hari' => 'Jumat', 'buka' => '08:00', 'tutup' => '17:00', 'jam' => '08.00 – 17.00 WIB', 'operasional' => true],
        6 => ['hari' => 'Sabtu', 'buka' => null, 'tutup' => null, 'jam' => 'Tutup', 'operasional' => false],
        7 => ['hari' => 'Minggu', 'buka' => null, 'tutup' => null, 'jam' => 'Tutup', 'operasional' => false],
    ],

    // Media sosial resmi (TODO: isi tautan resmi bila tersedia)
    'media_sosial' => [],

    // Aset foto kantor yang benar-benar tersedia di public/images
    'aset' => [
        'logo_utama' => 'images/logo.png',
        'logo_cadangan' => 'images/bpjs-ketenagakerjaan-logo.png',
        'gedung' => [
            'path' => 'images/kantor/gedung-medan-kota.jpg',
            'width' => 1024,
            'height' => 644,
            'alt' => 'Gedung Kantor BPJS Ketenagakerjaan Cabang Medan Kota tampak depan',
        ],
        'ruang_pelayanan' => [
            'path' => 'images/kantor/ruang-pelayanan.jpg',
            'width' => 1024,
            'height' => 644,
            'alt' => 'Interior ruang pelayanan peserta BPJS Ketenagakerjaan Cabang Medan Kota',
        ],
    ],
];
