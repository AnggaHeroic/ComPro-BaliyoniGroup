<?php

/*
 | Data PLACEHOLDER untuk mockup. Semua teks dan daftar unit usaha di sini hanya contoh
 | dan akan diganti setelah konten final diputuskan. Mudah dipindah ke database kelak.
 */

$lorem = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.';

return [
    'brand' => [
        'name' => 'Baliyoni Group',
        'wordmark' => 'BALIYONI GROUP',
        'tagline' => 'Lorem ipsum dolor sit amet',
        'description' => $lorem,
        'city' => 'Lorem Ipsum',
    ],

    'contact' => [
        'phone' => '(000) 000-0000',
        'mobile' => '+62 800-0000-0000',
        'email' => 'lorem@ipsum.test',
        'address' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit No. 00',
        'hours' => [
            ['day' => 'Senin - Jumat', 'time' => '00.00 - 00.00'],
            ['day' => 'Sabtu', 'time' => '00.00 - 00.00'],
            ['day' => 'Minggu & hari libur', 'time' => 'Tutup'],
        ],
    ],

    'navigation' => [
        ['label' => 'Beranda', 'route' => 'home', 'match' => 'home'],
        ['label' => 'Tentang', 'route' => 'about', 'match' => 'about'],
        ['label' => 'Unit Usaha', 'route' => 'companies', 'match' => 'companies*', 'mega' => true],
        ['label' => 'Portofolio', 'route' => 'portfolio', 'match' => 'portfolio*'],
        // cta: tampil sebagai tombol di kanan navbar desktop, bukan tautan menu biasa.
        ['label' => 'Kontak', 'route' => 'contact', 'match' => 'contact', 'cta' => true],
    ],

    // Halaman opsional: belum masuk menu utama, hanya ditautkan dari footer. Keputusan ada pada atasan.
    'footer_links' => [
        ['label' => 'Berita', 'route' => 'news'],
    ],

    'companies' => [
        ['slug' => 'lorem-ipsum-satu', 'name' => 'Lorem Ipsum Satu', 'sector' => 'Dolor Sit', 'phone' => '(000) 000-0000', 'email' => 'lorem-ipsum-satu@lorem-ipsum.test', 'website' => 'https://lorem-ipsum-satu.lorem-ipsum.test'],
        ['slug' => 'dolor-sit-dua', 'name' => 'Dolor Sit Dua', 'sector' => 'Amet Consectetur', 'phone' => '(000) 000-0000', 'email' => 'dolor-sit-dua@lorem-ipsum.test', 'website' => 'https://dolor-sit-dua.lorem-ipsum.test'],
        ['slug' => 'amet-tiga', 'name' => 'Amet Tiga', 'sector' => 'Adipiscing Elit', 'phone' => '(000) 000-0000', 'email' => 'amet-tiga@lorem-ipsum.test', 'website' => 'https://amet-tiga.lorem-ipsum.test'],
        ['slug' => 'consectetur-empat', 'name' => 'Consectetur Empat', 'sector' => 'Sed Eiusmod', 'phone' => '(000) 000-0000', 'email' => 'consectetur-empat@lorem-ipsum.test', 'website' => 'https://consectetur-empat.lorem-ipsum.test'],
        ['slug' => 'adipiscing-lima', 'name' => 'Adipiscing Lima', 'sector' => 'Tempor Incididunt', 'phone' => '(000) 000-0000', 'email' => 'adipiscing-lima@lorem-ipsum.test', 'website' => 'https://adipiscing-lima.lorem-ipsum.test'],
        ['slug' => 'elit-enam', 'name' => 'Elit Enam', 'sector' => 'Labore Dolore', 'phone' => '(000) 000-0000', 'email' => 'elit-enam@lorem-ipsum.test', 'website' => 'https://elit-enam.lorem-ipsum.test'],
    ],

    'stats' => [
        ['value' => '00+', 'label' => 'Lorem ipsum'],
        ['value' => '00', 'label' => 'Dolor sit amet'],
        ['value' => '000+', 'label' => 'Consectetur'],
        ['value' => '00K', 'label' => 'Adipiscing elit'],
    ],

    'values' => [
        ['title' => 'Lorem Ipsum', 'icon' => 'shield'],
        ['title' => 'Dolor Sit', 'icon' => 'check'],
        ['title' => 'Amet Elit', 'icon' => 'layers'],
    ],

    'news' => [
        ['slug' => 'lorem-ipsum-dolor-sit', 'title' => 'Lorem ipsum dolor sit amet consectetur', 'category' => 'Korporat', 'date' => '00 Lorem 0000'],
        ['slug' => 'consectetur-adipiscing', 'title' => 'Consectetur adipiscing elit sed do eiusmod', 'category' => 'Kegiatan', 'date' => '00 Ipsum 0000'],
        ['slug' => 'tempor-incididunt', 'title' => 'Tempor incididunt ut labore et dolore magna', 'category' => 'Pengumuman', 'date' => '00 Dolor 0000'],
        ['slug' => 'ut-enim-ad-minim', 'title' => 'Ut enim ad minim veniam quis nostrud', 'category' => 'Korporat', 'date' => '00 Amet 0000'],
        ['slug' => 'duis-aute-irure', 'title' => 'Duis aute irure dolor in reprehenderit', 'category' => 'Kegiatan', 'date' => '00 Sit 0000'],
        ['slug' => 'excepteur-sint-occaecat', 'title' => 'Excepteur sint occaecat cupidatat non proident', 'category' => 'Pengumuman', 'date' => '00 Elit 0000'],
    ],

    'projects' => [
        ['slug' => 'proyek-lorem-ipsum', 'title' => 'Proyek Lorem Ipsum', 'unit' => 'lorem-ipsum-satu', 'year' => '0000'],
        ['slug' => 'proyek-dolor-sit', 'title' => 'Proyek Dolor Sit', 'unit' => 'dolor-sit-dua', 'year' => '0000'],
        ['slug' => 'proyek-amet-consectetur', 'title' => 'Proyek Amet Consectetur', 'unit' => 'amet-tiga', 'year' => '0000'],
        ['slug' => 'proyek-adipiscing-elit', 'title' => 'Proyek Adipiscing Elit', 'unit' => 'consectetur-empat', 'year' => '0000'],
        ['slug' => 'proyek-sed-eiusmod', 'title' => 'Proyek Sed Eiusmod', 'unit' => 'adipiscing-lima', 'year' => '0000'],
        ['slug' => 'proyek-tempor-incididunt', 'title' => 'Proyek Tempor Incididunt', 'unit' => 'elit-enam', 'year' => '0000'],
        ['slug' => 'proyek-labore-dolore', 'title' => 'Proyek Labore Dolore', 'unit' => 'lorem-ipsum-satu', 'year' => '0000'],
        ['slug' => 'proyek-magna-aliqua', 'title' => 'Proyek Magna Aliqua', 'unit' => 'amet-tiga', 'year' => '0000'],
        ['slug' => 'proyek-ut-enim', 'title' => 'Proyek Ut Enim', 'unit' => 'elit-enam', 'year' => '0000'],
    ],

    'management' => [
        ['name' => 'Nama Lorem Ipsum', 'position' => 'Jabatan Dolor Sit'],
        ['name' => 'Nama Dolor Amet', 'position' => 'Jabatan Consectetur'],
        ['name' => 'Nama Sit Elit', 'position' => 'Jabatan Adipiscing'],
        ['name' => 'Nama Amet Sed', 'position' => 'Jabatan Eiusmod'],
        ['name' => 'Nama Elit Tempor', 'position' => 'Jabatan Incididunt'],
        ['name' => 'Nama Sed Labore', 'position' => 'Jabatan Dolore'],
    ],

    'jobs' => [
        ['title' => 'Posisi Lorem Ipsum', 'company' => 'Lorem Ipsum Satu', 'type' => 'Penuh Waktu', 'location' => 'Lorem'],
        ['title' => 'Posisi Dolor Sit', 'company' => 'Dolor Sit Dua', 'type' => 'Penuh Waktu', 'location' => 'Ipsum'],
        ['title' => 'Posisi Amet Elit', 'company' => 'Amet Tiga', 'type' => 'Kontrak', 'location' => 'Dolor'],
        ['title' => 'Posisi Consectetur', 'company' => 'Consectetur Empat', 'type' => 'Magang', 'location' => 'Lorem'],
    ],

    'lorem' => $lorem,
];
