<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Buku Tamu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <?php
require 'koneksi.php';


  $edit = $koneksi->query("SELECT * FROM tamu WHERE id=$_GET[id]");
  $data = mysqli_fetch_array($edit);
  ?>
  <div class="container mt-4">
    <h1>Edit Data Buku Tamu</h1>

    <form method="post" action="proses.php?id=<?php echo $_GET['id'] ?>">
      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" class="form-control" name="nama"
          value="<?php echo $data['nama']; ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="text" class="form-control" name="email"
          value="<?php echo $data['email']; ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Komentar</label>
        <textarea class="form-control" name="komentar"
          rows="4"><?php echo $data['komentar']; ?></textarea>
      </div>

      <input type="submit" name="Edit" class="btn btn-primary btn-sm" value="Edit">
      <a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>