<?php
include '../db.php';
include 'admin_header.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM galeri WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal_kegiatan = $_POST['tanggal_kegiatan'];
    $old_gambar = $row['gambar'];

    if ($_FILES['gambar']['name']) {
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        $ekstensi = pathinfo($gambar, PATHINFO_EXTENSION);
        $namaBaru = time().'_'.rand(100,999).'.'.$ekstensi;
        move_uploaded_file($tmp, "../public/uploads/".$namaBaru);
        // Hapus file lama
        if(file_exists("../public/uploads/$old_gambar")) unlink("../public/uploads/$old_gambar");
    } else {
        $namaBaru = $old_gambar;
    }

    $stmt = $conn->prepare("UPDATE galeri SET judul=?, deskripsi=?, tanggal_kegiatan=?, gambar=? WHERE id=?");
    $stmt->bind_param("ssssi", $judul, $deskripsi, $tanggal_kegiatan, $namaBaru, $id);
    $stmt->execute();

    header("Location: galeri_list.php?msg=edit");
    exit;
}
?>
<div class="admin-main">
  <h2>Edit Galeri</h2>
  <form method="post" enctype="multipart/form-data" class="form-upload">
    <label>Judul</label>
    <input type="text" name="judul" value="<?= htmlspecialchars($row['judul']) ?>" required>
    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="3" required><?= htmlspecialchars($row['deskripsi']) ?></textarea>
    <label>Foto</label>
    <img src="../public/uploads/<?= htmlspecialchars($row['gambar']) ?>" width="130" style="margin-bottom:7px;">
    <label>Tanggal Kegiatan</label>
    <input type="date" name="tanggal_kegiatan" value="<?= htmlspecialchars($row['tanggal_kegiatan']) ?>" required>
    <input type="file" name="gambar" accept="image/*">
    <button type="submit">Update</button>
  </form>
</div>
