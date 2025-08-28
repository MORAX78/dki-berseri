<?php
include '../db.php';
$id = intval($_GET['id']);
// Hapus gambar juga jika ada
$result = $conn->query("SELECT gambar FROM agenda WHERE id = $id");
$row = $result->fetch_assoc();
if($row && $row['gambar']){
  @unlink("../public/uploads/".$row['gambar']);
}
$conn->query("DELETE FROM agenda WHERE id = $id");
header("Location: agenda_list.php?msg=hapus");
exit;
?>
