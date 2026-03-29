<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Info Buku - Tugas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">
<h1 class="mb-4">Daftar Buku Perpustakaan</h1>

<?php
// Buku 1
$judul1 = "Pemrograman PHP Modern";
$pengarang1 = "Budi Raharjo";
$penerbit1 = "Informatika";
$tahun1 = 2022;
$isbn1 = "978-602-1111";
$harga1 = 120000;
$stok1 = 15;
$kategori1 = "Programming";
$bahasa1 = "Indonesia";
$halaman1 = 450;
$berat1 = 700;

// Buku 2
$judul2 = "MySQL Database Administration";
$pengarang2 = "Andi Setiawan";
$penerbit2 = "Elex Media";
$tahun2 = 2021;
$isbn2 = "978-602-2222";
$harga2 = 135000;
$stok2 = 10;
$kategori2 = "Database";
$bahasa2 = "Inggris";
$halaman2 = 520;
$berat2 = 800;

// Buku 3
$judul3 = "Belajar HTML & CSS";
$pengarang3 = "Rudi Hartono";
$penerbit3 = "Gramedia";
$tahun3 = 2020;
$isbn3 = "978-602-3333";
$harga3 = 95000;
$stok3 = 20;
$kategori3 = "Web Design";
$bahasa3 = "Indonesia";
$halaman3 = 300;
$berat3 = 500;

// Buku 4
$judul4 = "Laravel Web Development";
$pengarang4 = "Agus Saputra";
$penerbit4 = "Informatika";
$tahun4 = 2023;
$isbn4 = "978-602-4444";
$harga4 = 150000;
$stok4 = 12;
$kategori4 = "Programming";
$bahasa4 = "Inggris";
$halaman4 = 600;
$berat4 = 900;
?>

<div class="row">

<!-- Buku 1 -->
<div class="col-md-6 mb-4">
<div class="card">
<div class="card-header bg-primary text-white">
<h5><?php echo $judul1; ?></h5>
<span class="badge bg-success"><?php echo $kategori1; ?></span>
</div>

<div class="card-body">
<p><b>Pengarang:</b> <?php echo $pengarang1; ?></p>
<p><b>Penerbit:</b> <?php echo $penerbit1; ?></p>
<p><b>Tahun:</b> <?php echo $tahun1; ?></p>
<p><b>ISBN:</b> <?php echo $isbn1; ?></p>
<p><b>Harga:</b> Rp <?php echo number_format($harga1,0,",","."); ?></p>
<p><b>Stok:</b> <?php echo $stok1; ?> buku</p>
<p><b>Bahasa:</b> <?php echo $bahasa1; ?></p>
<p><b>Halaman:</b> <?php echo $halaman1; ?></p>
<p><b>Berat:</b> <?php echo $berat1; ?> gram</p>
</div>
</div>
</div>

<!-- Buku 2 -->
<div class="col-md-6 mb-4">
<div class="card">
<div class="card-header bg-dark text-white">
<h5><?php echo $judul2; ?></h5>
<span class="badge bg-warning"><?php echo $kategori2; ?></span>
</div>

<div class="card-body">
<p><b>Pengarang:</b> <?php echo $pengarang2; ?></p>
<p><b>Penerbit:</b> <?php echo $penerbit2; ?></p>
<p><b>Tahun:</b> <?php echo $tahun2; ?></p>
<p><b>ISBN:</b> <?php echo $isbn2; ?></p>
<p><b>Harga:</b> Rp <?php echo number_format($harga2,0,",","."); ?></p>
<p><b>Stok:</b> <?php echo $stok2; ?> buku</p>
<p><b>Bahasa:</b> <?php echo $bahasa2; ?></p>
<p><b>Halaman:</b> <?php echo $halaman2; ?></p>
<p><b>Berat:</b> <?php echo $berat2; ?> gram</p>
</div>
</div>
</div>

<!-- Buku 3 -->
<div class="col-md-6 mb-4">
<div class="card">
<div class="card-header bg-info text-white">
<h5><?php echo $judul3; ?></h5>
<span class="badge bg-danger"><?php echo $kategori3; ?></span>
</div>

<div class="card-body">
<p><b>Pengarang:</b> <?php echo $pengarang3; ?></p>
<p><b>Penerbit:</b> <?php echo $penerbit3; ?></p>
<p><b>Tahun:</b> <?php echo $tahun3; ?></p>
<p><b>ISBN:</b> <?php echo $isbn3; ?></p>
<p><b>Harga:</b> Rp <?php echo number_format($harga3,0,",","."); ?></p>
<p><b>Stok:</b> <?php echo $stok3; ?> buku</p>
<p><b>Bahasa:</b> <?php echo $bahasa3; ?></p>
<p><b>Halaman:</b> <?php echo $halaman3; ?></p>
<p><b>Berat:</b> <?php echo $berat3; ?> gram</p>
</div>
</div>
</div>

<!-- Buku 4 -->
<div class="col-md-6 mb-4">
<div class="card">
<div class="card-header bg-success text-white">
<h5><?php echo $judul4; ?></h5>
<span class="badge bg-primary"><?php echo $kategori4; ?></span>
</div>

<div class="card-body">
<p><b>Pengarang:</b> <?php echo $pengarang4; ?></p>
<p><b>Penerbit:</b> <?php echo $penerbit4; ?></p>
<p><b>Tahun:</b> <?php echo $tahun4; ?></p>
<p><b>ISBN:</b> <?php echo $isbn4; ?></p>
<p><b>Harga:</b> Rp <?php echo number_format($harga4,0,",","."); ?></p>
<p><b>Stok:</b> <?php echo $stok4; ?> buku</p>
<p><b>Bahasa:</b> <?php echo $bahasa4; ?></p>
<p><b>Halaman:</b> <?php echo $halaman4; ?></p>
<p><b>Berat:</b> <?php echo $berat4; ?> gram</p>
</div>
</div>
</div>

</div>
</div>

</body>
</html>