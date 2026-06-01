<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION["user"])){
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id_pesanan = $_GET['id'];

    $query = "DELETE FROM pesanan WHERE nomor_pesanan = '$id_pesanan'";
    $eksekusi = mysqli_query($conn, $query);

    if ($eksekusi) {
        echo "<script>
                alert('Data pesanan berhasil dihapus!');
                window.location.href = 'dashboard.php';
              </script>";
        exit;
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
} else {
    header("Location: dashboard.php");
    exit;
}
?>