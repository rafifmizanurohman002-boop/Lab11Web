<?php
// module/latihan/mahasiswa.php - Latihan 1: class & object Mahasiswa
$mhs1 = new Mahasiswa("312510377", "Rafif Mizanurohman", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510001", "Budi Santoso", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510002", "Citra Lestari", "Teknik Komputer");

// membuktikan object independen: prodi mhs1 diubah, mhs2 & mhs3 tetap
$mhs1->ubahProgramStudi("Data Science");
?>
<h2>Latihan 1: Class dan Object Mahasiswa</h2>

<div class="kartu" id="mhs-1">
    <h3>Mahasiswa 1 (setelah ubah program studi)</h3>
    <?php $mhs1->tampilkanData(); ?>
</div>

<div class="kartu" id="mhs-2">
    <h3>Mahasiswa 2</h3>
    <?php $mhs2->tampilkanData(); ?>
</div>

<div class="kartu" id="mhs-3">
    <h3>Mahasiswa 3</h3>
    <?php $mhs3->tampilkanData(); ?>
</div>

<p class="pesan-info">
    Program studi mahasiswa 1 berubah menjadi <b>Data Science</b>, sedangkan
    mahasiswa 2 dan 3 tetap <b>Sistem Informasi</b> dan <b>Teknik Komputer</b>
    &mdash; membuktikan setya object memiliki property yang independen.
</p>
