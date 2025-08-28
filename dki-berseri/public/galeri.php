<?php
include '../db.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Galeri - RPTRA DKI Berseri</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<?php include 'header.php'; ?>
<div class="galeri-header">
  <h1>Galeri Kegiatan</h1>
  <p>
    Daftar galeri kegiatan RPTRA DKI Berseri
  </p>
</div>
<div class="container">
  <div class="galeri-grid">
    <?php
    $result = $conn->query("SELECT * FROM galeri ORDER BY tanggal_upload DESC");
    while($row = $result->fetch_assoc()): ?>
      <div class="galeri-card">
        <a href="uploads/<?= htmlspecialchars($row['gambar']) ?>" target="_blank" rel="noopener">
          <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['judul']) ?>" style="width:100%;object-fit:cover;border-radius:9px;">
        </a>
        <h3><?= htmlspecialchars($row['judul']) ?></h3>
        <p><?= htmlspecialchars($row['deskripsi']) ?></p>
        <div class="galeri-date">Tanggal Kegiatan: <?= date('d M Y', strtotime($row['tanggal_kegiatan'])) ?></div>
      </div>
    <?php endwhile; ?>
  </div>
</div>
<?php include 'footer.php'; ?>
