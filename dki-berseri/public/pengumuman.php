<?php
include '../db.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pengumuman - RPTRA DKI Berseri</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<?php include 'header.php'; ?>
<div class="agenda-header">
  <h1>Pengumuman</h1>
  <p>Info terbaru, pemberitahuan penting, dan pengumuman resmi RPTRA DKI Berseri.</p>
</div>
<div class="container">
  <div class="pengumuman-list">
    <?php
    $result = $conn->query("SELECT * FROM pengumuman ORDER BY tanggal DESC");
    while($row = $result->fetch_assoc()): ?>
      <div class="pengumuman-card">
        <div class="pengumuman-img-wrapper">
          <?php if($row['gambar']): ?>
            <img class="pengumuman-img" src="uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['judul']) ?>">
          <?php endif; ?>
        </div>
        <div class="pengumuman-content">
          <div class="pengumuman-title"><?= htmlspecialchars($row['judul']) ?></div>
          <div class="pengumuman-date"><i class="fa fa-calendar"></i> <?= date('d F Y', strtotime($row['tanggal'])) ?></div>
          <div class="pengumuman-isi"><?= nl2br(htmlspecialchars($row['isi'])) ?></div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<?php include 'footer.php'; ?>
