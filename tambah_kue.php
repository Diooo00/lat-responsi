<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

require_once(__DIR__ . "/koneksi.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = $_POST["nama"];
    $harga = $_POST["harga"];
    $stok = $_POST["stok"];

    $upload_dir = "uploads/";

    $nama_foto = uniqid() . "_" . $_FILES["foto"]["name"];
    $target_file = $upload_dir . $nama_foto;

    if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {

        $sql = "INSERT INTO kue (nama, harga, stok, foto) VALUES (?, ?, ?, ?)";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("siis", $nama, $harga, $stok, $nama_foto);

        if ($stmt->execute()) {
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Gagal menambah kue!</div>";
        }

    } else {
        echo "<div class='alert alert-danger'>Upload foto gagal!</div>";
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Kue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
      <div class="card" style="width: 44rem; margin: 100px auto; padding: 20px;">
        
            <h2>Tambah Kue</h2>
            
            <form action="" method="POST" enctype="multipart/form-data" class="mt-3">
                
                <div class="mb-3">
                    <label class="form-label">Foto Kue</label>
                    <input type="file" name="foto" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Nama Kue</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Tambah</button>
                <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                
            </form>
        
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>