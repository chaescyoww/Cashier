<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Produk;

$produk = Produk::where('NamaProduk', 'Espresso')->first();

if ($produk) {
    // Hapus detail penjualan terlebih dahulu jika ada
    $produk->detailPenjualan()->delete();
    // Kemudian hapus produk
    $produk->delete();
    echo "Produk Espresso dan relasi-nya berhasil dihapus.\n";
} else {
    echo "Produk Espresso tidak ditemukan.\n";
}
?>
