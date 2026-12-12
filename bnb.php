<?php
/**
 * Kombinasi total harga termurah dengan Branch and Bound (tanpa OOP).
 * Setiap produk dibeli dari 1 toko. Total = harga + ongkir tiap toko yang dipakai (sekali per toko).
 */

// Semua produk dalam satu array (ongkir ikut di tiap baris sesuai tokonya)
$produk = [
    ['nama' => 'Beras',  'toko' => 'A', 'harga' => 62000, 'ongkir' => 10000],
    ['nama' => 'Beras',  'toko' => 'B', 'harga' => 60000, 'ongkir' => 15000],
    ['nama' => 'Beras',  'toko' => 'C', 'harga' => 65000, 'ongkir' => 8000],
    ['nama' => 'Minyak', 'toko' => 'A', 'harga' => 28000, 'ongkir' => 10000],
    ['nama' => 'Minyak', 'toko' => 'B', 'harga' => 30000, 'ongkir' => 15000],
    ['nama' => 'Minyak', 'toko' => 'C', 'harga' => 26000, 'ongkir' => 8000],
    ['nama' => 'Gula',   'toko' => 'A', 'harga' => 16000, 'ongkir' => 10000],
    ['nama' => 'Gula',   'toko' => 'B', 'harga' => 15000, 'ongkir' => 15000],
    ['nama' => 'Gula',   'toko' => 'C', 'harga' => 17000, 'ongkir' => 8000],
    ['nama' => 'Telur',  'toko' => 'A', 'harga' => 30000, 'ongkir' => 10000],
    ['nama' => 'Telur',  'toko' => 'B', 'harga' => 32000, 'ongkir' => 15000],
    ['nama' => 'Telur',  'toko' => 'C', 'harga' => 29000, 'ongkir' => 8000],
    ['nama' => 'Kopi',   'toko' => 'B', 'harga' => 22000, 'ongkir' => 15000],
    ['nama' => 'Kopi',   'toko' => 'C', 'harga' => 20000, 'ongkir' => 8000],
];

// ---- Variabel global (dideklarasikan manual) ----
$opsi    = [];                             // opsi tiap produk, termurah dulu
$sisaMin = [];                             // total harga termurah dari produk ke-i sampai akhir
$best    = ['total' => INF, 'produk' => []];

// Kelompokkan penawaran per nama produk
$grup = [];
foreach ($produk as $p) {
    $grup[$p['nama']][] = $p;
}
foreach ($grup as $penawaran) {
    usort($penawaran, fn($a, $b) => $a['harga'] <=> $b['harga']);
    $opsi[] = $penawaran;
}

// Pra-hitung lower bound sisa produk
$n = count($opsi);
$sisaMin = array_fill(0, $n + 1, 0);
for ($i = $n - 1; $i >= 0; $i--) {
    $sisaMin[$i] = $sisaMin[$i + 1] + $opsi[$i][0]['harga'];
}

// ---- Branch and Bound ----
function branch(int $i, float $biaya, array $pilihan): void
{
    global $opsi, $sisaMin, $best;

    // Semua produk sudah dipilih
    if ($i === count($opsi)) {
        if ($biaya < $best['total']) {
            $best = ['total' => $biaya, 'produk' => $pilihan];
        }
        return;
    }

    $tokoDipakai = array_column($pilihan, 'toko');

    foreach ($opsi[$i] as $p) {
        $biayaBaru = $biaya + $p['harga'] + (in_array($p['toko'], $tokoDipakai) ? 0 : $p['ongkir']);

        // Bound: pangkas jika tidak mungkin lebih murah dari solusi terbaik
        if ($biayaBaru + $sisaMin[$i + 1] >= $best['total']) {
            continue;
        }

        branch($i + 1, $biayaBaru, array_merge($pilihan, [$p]));
    }
}

branch(0, 0, []);

// ---- Hasil: array produk terpilih ----
print_r($best['produk']);
