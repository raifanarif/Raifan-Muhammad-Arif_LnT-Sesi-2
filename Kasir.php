<?php
date_default_timezone_set("Asia/Jakarta");

// =======================
// Data Produk
// =======================
$produk = [
    ["kode" => "A001", "nama" => "Indomie Goreng", "harga" => 3500, "stok" => 100],
    ["kode" => "A002", "nama" => "Teh Botol Sosro", "harga" => 4000, "stok" => 50],
    ["kode" => "A003", "nama" => "Susu Ultra Milk", "harga" => 12000, "stok" => 30],
    ["kode" => "A004", "nama" => "Roti Tawar Sari Roti", "harga" => 15000, "stok" => 20],
    ["kode" => "A005", "nama" => "Minyak Goreng Bimoli 1L", "harga" => 18000, "stok" => 15]
];

// =======================
// 1. Fungsi cariProduk()
// =======================
function cariProduk($array_produk, $kode) {
    foreach ($array_produk as $p) {
        if ($p["kode"] == $kode) {
            return $p;
        }
    }
    return null;
}

// =======================
// 2. Fungsi hitungSubtotal()
// =======================
function hitungSubtotal($harga, $jumlah) {
    return $harga * $jumlah;
}

// =======================
// 3. Fungsi hitungDiskon()
// =======================
function hitungDiskon($total) {
    if ($total >= 100000) {
        return $total * 0.10;
    } elseif ($total >= 50000) {
        return $total * 0.05;
    } else {
        return 0;
    }
}

// =======================
// 4. Fungsi hitungPajak()
// =======================
function hitungPajak($total, $persen = 11) {
    return $total * ($persen / 100);
}

// =======================
// 5. Fungsi kurangiStok()
// =======================
function kurangiStok(&$produk, $jumlah) {
    $produk["stok"] -= $jumlah;
}

// =======================
// 6. Fungsi formatRupiah()
// =======================
function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// =======================
// 7. Fungsi buatStrukBelanja()
// =======================
function buatStrukBelanja($transaksi, &$array_produk) {
    echo "========================================\n";
    echo "        MINIMARKET SEJAHTERA\n";
    echo "========================================\n";
    echo "Tanggal: " . date("d F Y") . "\n\n";

    $subtotal = 0;

    foreach ($transaksi as $item) {
        $produk = cariProduk($array_produk, $item["kode"]);
        if ($produk) {
            $sub = hitungSubtotal($produk["harga"], $item["jumlah"]);
            $subtotal += $sub;
            kurangiStok($array_produk[array_search($produk, $array_produk)], $item["jumlah"]);

            echo $produk["nama"] . "\n";
            printf("%s x %d\t= %s\n\n",
                formatRupiah($produk["harga"]),
                $item["jumlah"],
                formatRupiah($sub)
            );
        }
    }

    $diskon = hitungDiskon($subtotal);
    $setelahDiskon = $subtotal - $diskon;
    $pajak = hitungPajak($setelahDiskon);
    $totalBayar = $setelahDiskon + $pajak;

    echo "----------------------------------------\n";
    echo "Subtotal\t\t= " . formatRupiah($subtotal) . "\n";
    echo "Diskon\t\t\t= " . formatRupiah($diskon) . "\n";
    echo "Subtotal stl diskon\t= " . formatRupiah($setelahDiskon) . "\n";
    echo "PPN (11%)\t\t= " . formatRupiah($pajak) . "\n";
    echo "----------------------------------------\n";
    echo "TOTAL BAYAR\t\t= " . formatRupiah($totalBayar) . "\n";
    echo "========================================\n\n";

    echo "Status Stok Setelah Transaksi:\n";
    foreach ($array_produk as $p) {
        echo "- " . $p["nama"] . ": " . $p["stok"] . " pcs\n";
    }
    echo "========================================\n";
    echo "   Terima kasih atas kunjungan Anda\n";
    echo "========================================\n";
}

// =======================
// Simulasi Transaksi
// =======================
$transaksi = [
    ["kode" => "A001", "jumlah" => 5], // Indomie Goreng
    ["kode" => "A003", "jumlah" => 2], // Susu Ultra Milk
    ["kode" => "A004", "jumlah" => 1]  // Roti Tawar
];

buatStrukBelanja($transaksi, $produk);
?>
