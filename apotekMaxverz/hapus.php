<?php
include 'config.php';

$id = $_GET['id'];

$query = "DELETE FROM obat WHERE id_obat='$id'";

if (mysqli_query($conn, $query)) {
    header("Location: index.php?pesan=hapus");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>