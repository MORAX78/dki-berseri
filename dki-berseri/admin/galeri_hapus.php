<?php
include '../db.php';
$id = $_GET['id'];
$result = $conn->query("SELECT gambar FROM galeri WHERE id=$id");
$row = $result->fetch_assoc();
if ($row && file_exists("../public/uploads/" . $row['gambar'])) {
    unlink("../public/uploads/" . $row['gambar']);
}
$conn->query("DELETE FROM galeri WHERE id=$id");
header("Location: galeri_list.php?msg=hapus");
exit;
?>
