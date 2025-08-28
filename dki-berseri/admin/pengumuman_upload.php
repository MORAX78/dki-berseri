<?php
include '../db.php';
include 'admin_header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = $_POST['tanggal'];
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $namaBaru = '';

    if($gambar){
        $ekstensi = pathinfo($gambar, PATHINFO_EXTENSION);
        $namaBaru = time().'_'.rand(100,999).'.'.$ekstensi;
        move_uploaded_file($tmp, "../public/uploads/".$namaBaru);
    }
    $stmt = $conn->prepare("INSERT INTO pengumuman (judul, isi, tanggal, gambar) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $judul, $isi, $tanggal, $namaBaru);
    $stmt->execute();

    header("Location: pengumuman_list.php?msg=sukses");
    exit;
}
?>
<div class="admin-main">
  <h2>Upload Pengumuman Baru</h2>
  <form method="post" enctype="multipart/form-data" class="form-upload">
    <label>Judul</label>
    <input type="text" name="judul" required>
    <label>Isi Pengumuman</label>
    <textarea name="isi" rows="4" required></textarea>
    <label>Tanggal</label>
    <input type="date" name="tanggal" required>
    <label>Gambar (jpg/png)</label>
    <input type="file" name="gambar" accept="image/*">
    <button type="submit">Upload</button>
  </form>
</div>
