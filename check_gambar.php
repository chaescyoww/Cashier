<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Produk;

$produk = Produk::all();

echo "Daftar produk dan gambarnya:\n";
echo "=============================\n";
foreach ($produk as $item) {
    echo "ID: {$item->ProdukID}\n";
    echo "Nama: {$item->NamaProduk}\n";
    echo "Gambar: " . ($item->Gambar ? $item->Gambar : "NULL") . "\n";
    echo "---\n";
}

echo "\n\nCek folder storage:\n";
$storagePath = 'storage/app/public/produk';
if (is_dir($storagePath)) {
    echo "Folder ada. File yang ada:\n";
    $files = scandir($storagePath);
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            echo "  - $file\n";
        }
    }
} else {
    echo "Folder tidak ada!\n";
}
?>
