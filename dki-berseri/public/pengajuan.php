<?php
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];
    $instansi = $_POST['instansi'];
    $ruangan = $_POST['ruangan'];
    $jam = $_POST['jam'];
    $deskripsi = $_POST['deskripsi'];

    $stmt = $conn->prepare("INSERT INTO pengajuan_kegiatan 
        (nama, email, no_hp, instansi, ruangan, jam, deskripsi) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $nama, $email, $no_hp, $instansi, $ruangan, $jam, $deskripsi);
    if ($stmt->execute()) {
        header("Location: ".$_SERVER['PHP_SELF']."?sukses=1");
        exit;
    } else {
        header("Location: ".$_SERVER['PHP_SELF']."?error=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pengajuan Kegiatan - RPTRA DKI Berseri</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<?php include 'header.php'; ?>
<body>
<div class="container" style="max-width:580px;margin:38px auto 38px auto;">
  <h2 style="color:#16a085;text-align:center;">Form Pengajuan Kegiatan</h2>
  <p style="color:#00000;text-align:center;">Isi lengkap formulir di bawah ini. Permintaan kegiatan dari anda 
    akan disampaikan ke Kelurahan untuk mendapatkan izin berkegiatan</p>

  <?php if (isset($_GET['sukses'])): ?>
    <div class="alert-success">Form berhasil dikirim!</div>
  <?php elseif (isset($_GET['error'])): ?>
    <div class="alert-error">Gagal mengirim pengajuan. Silakan coba lagi.</div>
  <?php endif; ?>

  <form method="post" class="form-pengajuan" style="margin-top:30px;">
    <label>Nama Lengkap</label>
    <input type="text" name="nama" required>
    <label>Email</label>
    <input type="email" name="email" required>
    <label>No. HP / WA</label>
    <input type="text" name="no_hp">
    <label>Instansi / Komunitas</label>
    <input type="text" name="instansi">
    <label>Ruangan / Tempat Kegiatan :</label>
    <select name="ruangan" required>
      <option value="">-- Pilih Tempat --</option>
      <option>Aula</option>
      <option>Lapangan</option>
    </select><br><br>
    <label>Jam / Waktu Kegiatan (Waktu Mulai - Waktu Selesai)</label>
    <input type="text" name="jam">
    <label>Deskripsi Kegiatan</label>
    <textarea name="deskripsi" rows="3" required></textarea>
    <button type="submit">Ajukan Kegiatan</button>
  </form>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
