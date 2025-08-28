<?php
// admin_header.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin | RPTRA DKI Berseri</title>
  <link rel="stylesheet" href="admin_dashboard.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<div class="admin-dashboard">
  <aside class="admin-sidebar">
    <div class="sidebar-logo">
      <img src="uploads/berseri-logo.jpg" alt="Logo RPTRA">
      <span>Admin Panel</span>
    </div>
    <ul>
      <li><a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>"><i class="fas fa-home"></i> Dashboard</a></li>
      <li><a href="galeri_list.php" class="<?= basename($_SERVER['PHP_SELF'])=='galeri_list.php'?'active':'' ?>"><i class="fas fa-images"></i> Manajemen Galeri</a></li>
      <li><a href="agenda_list.php" class="<?= basename($_SERVER['PHP_SELF'])=='agenda_list.php'?'active':'' ?>"><i class="fas fa-calendar"></i> Manajemen Agenda</a></li>
      <li><a href="pengumuman_list.php" class="<?= basename($_SERVER['PHP_SELF'])=='pengumuman_list.php'?'active':'' ?>"><i class="fas fa-bullhorn"></i> Manajemen Pengumuman</a></li>
      <li><a href="pengajuan_list.php" class="<?= basename($_SERVER['PHP_SELF'])=='pengajuan_list.php'?'active':'' ?>"><i class="fas fa-clipboard-list"></i> Daftar Pengajuan Kegiatan</a></li>
      <li><a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </aside>
  <main class="admin-main">
