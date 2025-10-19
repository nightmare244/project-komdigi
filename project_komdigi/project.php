<?php
// Baca file JSON
$data = file_get_contents("data.json");  // Pastikan file data.json ada di direktori yang sama
$json_data = json_decode($data, true);  // Decode JSON ke array asosiatif

// Jika tombol submit ditekan
if (isset($_POST['submit'])) {
    // Ambil data dari form
    $nama = $_POST["nama"];
    $kelas = $_POST["kelas"];

    // Tambahkan ke array
    $json_data[] = ["nama" => $nama, "kelas" => $kelas];

    // Simpan ke file JSON
    file_put_contents("data.json", json_encode($json_data, JSON_PRETTY_PRINT));

    // Simpan data terakhir untuk ditampilkan
    $last_input = ["nama" => $nama, "kelas" => $kelas];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container text-center mt-5">
    <h2 class="mb-4">Daftar Siswa</h2>

    <!-- Tabel Data -->
    <div class="d-flex justify-content-center">
      <table class="table table-bordered table-striped w-50 text-center shadow-sm">
        <thead class="table-dark">
          <tr>
            <th>Nama</th>
            <th>Kelas</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($json_data as $item): ?>
          <tr>
            <td><?= htmlspecialchars($item['nama']); ?></td>
            <td><?= htmlspecialchars($item['kelas']); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Form Input -->
    <form action="" method="post" class="mt-4 w-50 mx-auto p-3 border rounded bg-white shadow-sm">
      <h5 class="mb-3">Tambah Data Siswa</h5>
      <div class="mb-3">
        <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama" required>
      </div>
      <div class="mb-3">
        <input type="text" name="kelas" class="form-control" placeholder="Masukkan Kelas" required>
      </div>
      <input type="submit" name="submit" value="Submit" class="btn btn-primary w-100">
    </form>

    <!-- Hasil Input Ditampilkan di Bawah -->
    <?php if (isset($last_input)): ?>
      <div class="mt-4 w-50 mx-auto p-3 border rounded bg-white shadow-sm">
        <h6 class="text-success">✅ Data berhasil ditambahkan:</h6>
        <p><b>Nama:</b> <?= htmlspecialchars($last_input['nama']); ?></p>
        <p><b>Kelas:</b> <?= htmlspecialchars($last_input['kelas']); ?></p>
      </div>
    <?php endif; ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
