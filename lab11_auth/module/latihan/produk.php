<?php
// module/latihan/produk.php - Latihan Pengayaan A: class Produk
$produkA = new Produk("PRD-001", "Laptop", 95000000, 5);
$produkA->ubahHarga(90000000);
$produkA->tambahStok(3);

$produkB = new Produk("PRD-002", "Mouse", 150000, 20);
$produkB->kurangiStok(2);
?>
<h2>Latihan Pengayaan A: Class Produk</h2>

<div class="kartu" id="produk-a">
    <h3>Produk A (harga diubah, stok ditambah)</h3>
    <?php $produkA->tampilkanInfo(); ?>
</div>

<div class="kartu" id="produk-b">
    <h3>Produk B (stok dikurangi)</h3>
    <?php $produkB->tampilkanInfo(); ?>
</div>

<p class="pesan-info">
    Semua property <code>Produk</code> bersifat <b>private</b>; perubahan hanya
    dapat dilakukan lewat method <code>ubahHarga()</code>, <code>tambahStok()</code>,
    dan <code>kurangiStok()</code>.
</p>
