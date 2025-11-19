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

$sql = "SELECT * FROM kue WHERE id = ?";
$stmt = $connection->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Data tidak ditemukan!";
    exit();
}

$data = $result->fetch_assoc();


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = $_POST["nama"];
    $harga = $_POST["harga"];
    $stok = $_POST["stok"];

    if (!empty($_FILES["foto"]["name"])) {

        $upload_dir = "uploads/";
        $ext = pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION);
        $foto_baru = time() . "_edit." . $ext;
        $target_file = $upload_dir . $foto_baru;

        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {

            if (file_exists("uploads/" . $data["foto"])) {
                unlink("uploads/" . $data["foto"]);
            }

            $foto_final = $foto_baru;
        } else {
            echo "<div class='alert alert-danger'>Upload foto gagal!</div>";
            exit();
        }
    } else {
        $foto_final = $data["foto"];
    }

    $sql_update = "UPDATE kue SET nama=?, harga=?, stok=?, foto=? WHERE id=?";
    $stmt2 = $connection->prepare($sql_update);
    $stmt2->bind_param("siisi", $nama, $harga, $stok, $foto_final, $id);

    if ($stmt2->execute()) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<div class='alert alert-danger'>Gagal Update!</div>";
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Kue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body class="wrap">
      <div class="card" style="width: 44rem; margin: 100px auto; padding: 20px;">
            
            <h2>Edit Kue</h2>
            
            <form action="" method="POST" enctype="multipart/form-data" class="mt-3">
                
                <div class="mb-3">
                    <label class="form-label">Foto Saat Ini:</label><br>
                    <img src="uploads/<?php echo $data['foto']; ?>" width="200" class="rounded shadow">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Ganti Foto (opsional)</label>
                    <input type="file" name="foto" class="form-control">
                </div>
                
                <div class="mb-3">
                    <label>Nama Kue</label>
                    <input type="text" name="nama" class="form-control" value="<?php echo $data['nama']; ?>" required>
                </div>
                
                <div class="mb-3">
                    <label>Harga</label>
                    <input type="number" name="harga" class="form-control" value="<?php echo $data['harga']; ?>" required>
                </div>
                
                <div class="mb-3">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control" value="<?php echo $data['stok']; ?>" required>
                </div>
                
                <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
            </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>