<?php
include '../db.php';
include 'admin_header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal = $_POST['tanggal'];
    $waktu_mulai = $_POST['waktu_mulai'];
    $waktu_selesai = $_POST['waktu_selesai'];
    $lokasi = $_POST['lokasi'];
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $namaBaru = '';

    if($gambar){
        $ekstensi = pathinfo($gambar, PATHINFO_EXTENSION);
        $namaBaru = time().'_'.rand(100,999).'.'.$ekstensi;
        move_uploaded_file($tmp, "../public/uploads/".$namaBaru);
    }
    $stmt = $conn->prepare("INSERT INTO agenda (judul, deskripsi, tanggal, waktu_mulai, waktu_selesai, lokasi, gambar) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $judul, $deskripsi, $tanggal, $waktu_mulai, $waktu_selesai, $lokasi, $namaBaru);
    $stmt->execute();

    header("Location: agenda_list.php?msg=sukses");
    exit;
}
?>
<div class="admin-main">
  <h2>Upload Agenda Baru</h2>
  <form method="post" enctype="multipart/form-data" class="form-upload">
    <label>Judul</label>
    <input type="text" name="judul" required>
    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="3" required></textarea>
    <label>Tanggal</label>
    <input type="date" name="tanggal" required>
    <label>Waktu Mulai</label>
    <input type="time" name="waktu_mulai">
    <label>Waktu Selesai</label>
    <input type="time" name="waktu_selesai">
    <label>Lokasi</label>
    <input type="text" name="lokasi">
    <label>Gambar (jpg/png)</label>
    <input type="file" name="gambar" accept="image/*">
    <button type="submit">Upload</button>
  </form>
</div>
