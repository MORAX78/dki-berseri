<?php
include '../db.php';
include 'admin_header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal_kegiatan = $_POST['tanggal_kegiatan'];
    $tanggal_upload = date('Y-m-d');

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    if($gambar){
        $ekstensi = pathinfo($gambar, PATHINFO_EXTENSION);
        $namaBaru = time().'_'.rand(100,999).'.'.$ekstensi;
        move_uploaded_file($tmp, "../public/uploads/".$namaBaru);
    } else {
        $namaBaru = '';
    }

    $stmt = $conn->prepare("INSERT INTO galeri (judul, deskripsi, tanggal_kegiatan, gambar, tanggal_upload) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $judul, $deskripsi, $tanggal_kegiatan, $namaBaru, $tanggal_upload);
    $stmt->execute();

    header("Location: galeri_list.php?msg=sukses");
    exit;
}
?>
<div class="admin-main">
  <h2>Upload Galeri Baru</h2>
<form method="post" enctype="multipart/form-data" class="form-upload">
  <label>Judul</label>
  <input type="text" name="judul" required>
  <label>Deskripsi</label>
  <textarea name="deskripsi" rows="3" required></textarea>
  <label>Tanggal Kegiatan</label>
  <input type="date" name="tanggal_kegiatan" required>
  <label>Foto (jpg/png)</label>
  <input type="file" name="gambar" accept="image/*" required>
  <button type="submit">Upload</button>
</form>
</div>