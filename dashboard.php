<?php
session_start();

if(!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

require_once(__DIR__ . "/koneksi.php");
$sql = "SELECT * FROM kue ORDER BY id DESC";
$result = $connection->query($sql);
?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        .card-img-top {
            height: 200px;
            width: 100%;
            object-fit: cover;
        }
    </style>
  </head>
  <body>
    <div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Katalog Kue</h2>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

    <div class="row">

        <?php while($row = $result->fetch_assoc()): ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <img src="uploads/<?php echo $row['foto']; ?>" class="card-img-top">
                    
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $row['nama']; ?></h5>

                        <p class="card-text">
                            Harga: Rp <?php echo number_format($row['harga']); ?><br>
                            Stok: <?php echo $row['stok']; ?>
                        </p>

                        <a href="edit_kue.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="delete_kue.php?id=<?php echo $row['id']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus kue ini?');">
                           Delete
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>

    </div>

    <a href="tambah_kue.php" class="btn btn-success mt-3">Tambah Kue</a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>