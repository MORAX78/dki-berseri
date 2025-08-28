<?php
include '../db.php';
include 'admin_header.php';
$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
if ($msg == "sukses") {
    echo '<div style="background:#d4edda;color:#155724;padding:10px 20px;border-radius:7px;margin:18px auto 10px auto;max-width:700px;font-weight:500;text-align:center;">Galeri berhasil diupload!</div>';
} elseif ($msg == "gagal") {
    echo '<div style="background:#f8d7da;color:#721c24;padding:10px 20px;border-radius:7px;margin:18px auto 10px auto;max-width:700px;font-weight:500;text-align:center;">Upload galeri gagal. Coba lagi.</div>';
} elseif ($msg == "edit") {
    echo '<div style="background:#d1ecf1;color:#0c5460;padding:10px 20px;border-radius:7px;margin:18px auto 10px auto;max-width:700px;font-weight:500;text-align:center;">Galeri berhasil diupdate.</div>';
} elseif ($msg == "hapus") {
    echo '<div style="background:#fff3cd;color:#856404;padding:10px 20px;border-radius:7px;margin:18px auto 10px auto;max-width:700px;font-weight:500;text-align:center;">Galeri berhasil dihapus.</div>';
}
?>
<div class="admin-main">
  <h2>Daftar Galeri</h2>
  <a href="galeri_upload.php" class="btn">+ Upload Galeri Baru</a>
  <table class="galeri-table">
    <thead>
      <tr>
        <th>No</th>
        <th>Foto</th>
        <th>Judul</th>
        <th>Deskripsi</th>
        <th>Tanggal Kegiatan</th>
        <th>Tanggal Upload</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
    <?php
    $result = $conn->query("SELECT * FROM galeri ORDER BY tanggal_upload DESC");
    $no=1;
    while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><img src="../public/uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="galeri" style="width:64px;height:45px;object-fit:cover;"></td>
        <td><?= htmlspecialchars($row['judul']) ?></td>
        <td><?= htmlspecialchars($row['deskripsi']) ?></td>
        <td><?= date('d M Y', strtotime($row['tanggal_kegiatan'])) ?></td>
        <td><?= date('d M Y', strtotime($row['tanggal_upload'])) ?></td>
        <td>
          <a href="galeri_edit.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
          <a href="galeri_hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus data ini?')" class="btn-hapus">Hapus</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
