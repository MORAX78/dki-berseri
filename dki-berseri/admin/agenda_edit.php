<?php
include '../db.php';
include 'admin_header.php';

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM agenda WHERE id = $id");
$data = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal = $_POST['tanggal'];
    $waktu_mulai = $_POST['waktu_mulai'];
    $waktu_selesai = $_POST['waktu_selesai'];
    $lokasi = $_POST['lokasi'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $namaBaru = $data['gambar'];

    if($gambar){
        $ekstensi = pathinfo($gambar, PATHINFO_EXTENSION);
        $namaBaru = time().'_'.rand(100,999).'.'.$ekstensi;
        move_uploaded_file($tmp, "../public/uploads/".$namaBaru);
    }

    $stmt = $conn->prepare("UPDATE agenda SET judul=?, deskripsi=?, tanggal=?, waktu_mulai=?, waktu_selesai=?, lokasi=?, gambar=? WHERE id=?");
    $stmt->bind_param("sssssssi", $judul, $deskripsi, $tanggal, $waktu_mulai, $waktu_selesai, $lokasi, $namaBaru, $id);
    $stmt->execute();

    header("Location: agenda_list.php?msg=edit");
    exit;
}
?>
<div class="admin-main">
  <h2>Edit Agenda</h2>
  <form method="post" enctype="multipart/form-data" class="form-upload">
    <label>Judul</label>
    <input type="text" name="judul" value="<?= htmlspecialchars($data['judul']) ?>" required>
    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="3" required><?= htmlspecialchars($data['deskripsi']) ?></textarea>
    <label>Tanggal</label>
    <input type="date" name="tanggal" value="<?= $data['tanggal'] ?>" required>
    <label>Waktu Mulai</label>
    <input type="time" name="waktu_mulai" value="<?= $data['waktu_mulai'] ?>">
    <label>Waktu Selesai</label>
    <input type="time" name="waktu_selesai" value="<?= $data['waktu_selesai'] ?>">
    <label>Lokasi</label>
    <input type="text" name="lokasi" value="<?= htmlspecialchars($data['lokasi']) ?>">
    <label>Gambar (jpg/png) - kosongkan jika tidak diubah</label>
    <input type="file" name="gambar" accept="image/*">
    <?php if($data['gambar']): ?>
      <img src="../public/uploads/<?= htmlspecialchars($data['gambar']) ?>" alt="agenda" style="width:100px;margin-top:8px;">
    <?php endif; ?>
    <button type="submit">Update</button>
  </form>
</div>
