<?php
include '../db.php';
include 'admin_header.php';
?>
<div class="admin-main">
  <h2>Daftar Pengajuan Kegiatan</h2>
  <table class="galeri-table">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>No HP</th>
        <th>Instansi</th>
        <th>Ruangan</th>
        <th>Jam</th>
        <th>Deskripsi</th>
        <th>Tanggal Pengajuan</th>
      </tr>
    </thead>
    <tbody>
    <?php
    $result = $conn->query("SELECT * FROM pengajuan_kegiatan ORDER BY tanggal_pengajuan DESC");
    $no = 1;
    while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['no_hp']) ?></td>
        <td><?= htmlspecialchars($row['instansi']) ?></td>
        <td><?= htmlspecialchars($row['ruangan']) ?></td>
        <td><?= htmlspecialchars($row['jam']) ?></td>
        <td><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></td>
        <td><?= date('d M Y H:i', strtotime($row['tanggal_pengajuan'])) ?></td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
