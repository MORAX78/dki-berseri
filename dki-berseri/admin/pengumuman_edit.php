<?php
include '../db.php';
include 'admin_header.php';

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM pengumuman WHERE id = $id");
$data = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = $_POST['tanggal'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $namaBaru = $data['gambar'];

    if($gambar){
        $ekstensi = pathinfo($gambar, PATHINFO_EXTENSION);
        $namaBaru = time().'_'.rand(100,999).'.'.$ekstensi;
        move_uploaded_file($tmp, "../public/uploads/".$namaBaru);
    }

    $stmt = $conn->prepare("UPDATE pengumuman SET judul=?, isi=?, tanggal=?, gambar=? WHERE id=?");
    $stmt->bind_param("ssssi", $judul, $isi, $tanggal, $namaBaru, $id);
    $stmt->execute();

    header("Location: pengumuman_list.php?msg=edit");
    exit;
}
?>
<div class="admin-main">
  <h2>Edit Pengumuman</h2>
  <form method="post" enctype="multipart/form-data" class="form-upload">
    <label>Judul</label>
    <input type="text" name="judul" value="<?= htmlspecialchars($data['judul']) ?>" required>
    <label>Isi</label>
    <textarea name="isi" rows="4" required><?= htmlspecialchars($data['isi']) ?></textarea>
    <label>Tanggal</label>
    <input type="date" name="tanggal" value="<?= $data['tanggal'] ?>" required>
    <label>Gambar (kosongkan jika tidak diubah)</label>
    <input type="file" name="gambar" accept="image/*">
    <?php if($data['gambar']): ?>
      <img src="../public/uploads/<?= htmlspecialchars($data['gambar']) ?>" alt="pengumuman" style="width:100px;margin-top:8px;">
    <?php endif; ?>
    <button type="submit">Update</button>
  </form>
</div>
