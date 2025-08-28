<?php
  // Mendapatkan nama file saat ini, misal "index.php"
  $current_page = basename($_SERVER['PHP_SELF']);
?>
<header class="main-header">
  <div class="nav-container">
    <a href="index.php" class="logo-title">
      <img src="uploads/berseri-logo.jpg" alt="Logo" class="logo-img">
      <span class="logo-text">RPTRA DKI Berseri</span>
    </a>
    <input type="checkbox" id="nav-toggle" class="nav-toggle">
    <label for="nav-toggle" class="nav-hamburger"><span></span></label>
    <nav>
      <ul>
        <li><a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">Beranda</a></li>
        <li><a href="galeri.php" class="<?= $current_page == 'galeri.php' ? 'active' : '' ?>">Galeri</a></li>
        <li><a href="agenda.php" class="<?= $current_page == 'agenda.php' ? 'active' : '' ?>">Agenda</a></li>
        <li><a href="pengumuman.php" class="<?= $current_page == 'pengumuman.php' ? 'active' : '' ?>">Pengumuman</a></li>
        <li><a href="tentang.php" class="<?= $current_page == 'tentang.php' ? 'active' : '' ?>">Tentang</a></li>
        <li><a href="kontak.php" class="<?= $current_page == 'kontak.php' ? 'active' : '' ?>">Kontak</a></li>
      </ul>
    </nav>
  </div>
</header>
