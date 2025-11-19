<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

require_once(__DIR__ . "/koneksi.php");

if (!isset($_GET["id"])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET["id"];

$sql = "SELECT foto FROM kue WHERE id = ?";
$stmt = $connection->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: dashboard.php");
    exit();
}

$data = $result->fetch_assoc();
$foto = $data["foto"];

$path = "uploads/" . $foto;
if (file_exists($path)) {
    unlink($path);
}

$sql_delete = "DELETE FROM kue WHERE id = ?";
$stmt2 = $connection->prepare($sql_delete);
$stmt2->bind_param("i", $id);

if ($stmt2->execute()) {
    header("Location: dashboard.php");
    exit();
} else {
    echo "Gagal menghapus data!";
}
?>
