<?php

// Data pengguna: password yang disimpan dalam bentuk HASH, bukan text asli
// Akun latihan: admin / rahasia123 dan Dew / pembeli123

$pengguna = [
    "admin" => [
        "nama" => "Admin Toko",
        "password" => '$2y$10$GgdhhQIS8laqqkI40etXSu00s0g/fENvWzd2MG1xL/Q9IwFjyaxfO',
    ],
    "Dew" => [
        "nama" => "Jeje Dew",
        "password" => '$2y$10$tEuh1l9g8gN5lCrsQc02PeWW17lAauDAPQN9iOaVFK3Zgtix2tjfm',
    ],
];

// Data produk (TAMBAHAN): kunci array = id produk
$produk = [
    1 => ["nama" => "Kopi Kintamani 250g", "harga" => 65000],
    2 => ["nama" => "Teh Hijau Bali 100g",  "harga" => 35000],
    3 => ["nama" => "Cokelat Batangan",      "harga" => 28000],
    4 => ["nama" => "Madu Hutan 300ml",      "harga" => 90000],
];
