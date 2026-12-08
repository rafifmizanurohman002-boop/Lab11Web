<?php
// module/latihan/mobil.php - praktik class Mobil (bagian 2 modul)
$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);
?>
<h2>Latihan: Class Mobil</h2>

<div class="kartu" id="mobil-pertama">
    <h3>Mobil pertama (default)</h3>
    <?php $mobilA->tampilkanInfo(); ?>
</div>

<?php $mobilA->gantiWarna("Merah"); ?>
<div class="kartu" id="mobil-pertama-ubah">
    <h3>Mobil pertama setelah ganti warna</h3>
    <?php $mobilA->tampilkanInfo(); ?>
</div>

<div class="kartu" id="mobil-kedua">
    <h3>Mobil kedua (object independen)</h3>
    <?php $mobilB->tampilkanInfo(); ?>
</div>

<p class="pesan-info">
    <code>$mobilA</code> dan <code>$mobilB</code> adalah dua object berbeda:
    perubahan warna pada <code>$mobilA</code> tidak mengubah <code>$mobilB</code>
    (warna mobil kedua tetap Hijau).
</p>
