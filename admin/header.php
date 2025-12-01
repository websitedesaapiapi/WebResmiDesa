<?php
require_once __DIR__ . '/../functions.php';
if (!is_logged_in() && basename($_SERVER['PHP_SELF']) !== 'login.php') {
    redirect('login.php');
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Admin - Desa Api-Api</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">Admin Desa Api-Api</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="adminNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="posts.php">Berita & Konten</a></li>
        <li class="nav-item"><a class="nav-link" href="apbdes.php">APBDes</a></li>
        <li class="nav-item"><a class="nav-link" href="statistik.php">Statistik</a></li>
        <li class="nav-item"><a class="nav-link" href="perangkat.php">Pemerintahan</a></li>
        <li class="nav-item"><a class="nav-link" href="agenda.php">Agenda</a></li>
        <li class="nav-item"><a class="nav-link" href="umkm.php">UMKM</a></li>
        <li class="nav-item"><a class="nav-link" href="surat.php">Surat</a></li>
        <li class="nav-item"><a class="nav-link" href="pengaduan.php">Pengaduan</a></li>
        <li class="nav-item"><a class="nav-link" href="profil.php">Profil Desa</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Keluar</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container pb-5">
