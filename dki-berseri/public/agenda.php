<?php
include '../db.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Agenda - RPTRA DKI Berseri</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<?php include 'header.php'; ?>
<div class="agenda-header">
  <h1>Agenda Kegiatan</h1>
  <p>Daftar agenda dan event terbaru di RPTRA DKI Berseri.</p>
</div>
<div class="agenda-container">
  <div class="agenda-grid">
    <?php
    $result = $conn->query("SELECT * FROM agenda ORDER BY tanggal DESC");
    while($row = $result->fetch_assoc()): ?>
      <div class="agenda-card">
        <?php if($row['gambar']): ?>
        <img class="agenda-img" src="uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['judul']) ?>">
        <?php endif; ?>
        <div class="agenda-content">
          <div class="agenda-title"><?= htmlspecialchars($row['judul']) ?></div>
          <div class="agenda-meta">
            <span><i class="fa fa-calendar"></i> <?= date('d F Y', strtotime($row['tanggal'])) ?></span>
            <?php if($row['waktu_mulai']): ?>
              <span><i class="fa fa-clock"></i> <?= substr($row['waktu_mulai'], 0, 5) ?><?= $row['waktu_selesai'] ? ' - '.substr($row['waktu_selesai'],0,5) : '' ?></span>
            <?php endif; ?>
          </div>
          <?php if($row['lokasi']): ?>
            <div class="agenda-lokasi"><i class="fa fa-map-marker-alt"></i> <?= htmlspecialchars($row['lokasi']) ?></div>
          <?php endif; ?>
          <div class="agenda-desc"><?= htmlspecialchars($row['deskripsi']) ?></div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>
<?php include 'footer.php'; ?>
