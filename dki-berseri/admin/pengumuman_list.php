<?php
include '../db.php';
include 'admin_header.php';
$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
if ($msg == "sukses") {
    echo '<div style="background:#d4edda;color:#155724;padding:10px 20px;border-radius:7px;margin:18px auto 10px auto;max-width:700px;font-weight:500;text-align:center;">Pengumuman berhasil diupload!</div>';
} elseif ($msg == "gagal") {
    echo '<div style="background:#f8d7da;color:#721c24;padding:10px 20px;border-radius:7px;margin:18px auto 10px auto;max-width:700px;font-weight:500;text-align:center;">Upload pengumuman gagal. Coba lagi.</div>';
} elseif ($msg == "edit") {
    echo '<div style="background:#d1ecf1;color:#0c5460;padding:10px 20px;border-radius:7px;margin:18px auto 10px auto;max-width:700px;font-weight:500;text-align:center;">Pengumuman berhasil diupdate.</div>';
} elseif ($msg == "hapus") {
    echo '<div style="background:#fff3cd;color:#856404;padding:10px 20px;border-radius:7px;margin:18px auto 10px auto;max-width:700px;font-weight:500;text-align:center;">Pengumuman berhasil dihapus.</div>';
}
?>
<div class="admin-main">
  <h2>Daftar Pengumuman</h2>
  <a href="pengumuman_upload.php" class="btn">+ Tambah Pengumuman Baru</a>
  <table class="galeri-table">
    <thead>
      <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Tanggal</th>
        <th>Gambar</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
    <?php
    $result = $conn->query("SELECT * FROM pengumuman ORDER BY tanggal DESC");
    $no=1;
    while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['judul']) ?></td>
        <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
        <td>
          <?php if($row['gambar']): ?>
            <img src="../public/uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="pengumuman" style="width:54px;height:38px;object-fit:cover;">
          <?php endif; ?>
        </td>
        <td>
          <a href="pengumuman_edit.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
          <a href="pengumuman_hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus pengumuman ini?')" class="btn-hapus">Hapus</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
