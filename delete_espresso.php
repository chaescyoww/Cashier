<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Produk;

$deleted = Produk::where('NamaProduk', 'Espresso')->delete();
echo "Produk Espresso berhasil dihapus. Jumlah baris terhapus: " . $deleted . "\n";
?>
