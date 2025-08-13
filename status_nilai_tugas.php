<?php
require_once 'inc_config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'siswa') {
    header('Location: index.php');
    exit;
}

$user_id = intval($_SESSION['user']['id']);
$nama_siswa = $_SESSION['user']['nama'];
$kelas = $_SESSION['user']['kelas'];
// Query gabungan penugasan + status tugas siswa
$sql = "
SELECT 
    p.id AS id_penugasan,
    p.nama_tugas,
    ts.nilai
FROM penugasan p
LEFT JOIN tugas_siswa ts 
    ON ts.id_penugasan = p.id 
    AND ts.id_siswa = $user_id
ORDER BY p.id ASC
";
$result = $conn->query($sql);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Status & Nilai Tugas - <?= htmlspecialchars($nama_siswa) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
  <div class="header">
    <div>
      <h2>Status & Nilai Tugas</h2>
      <small><?= htmlspecialchars($nama_siswa) ?> (Kelas: <?= htmlspecialchars($kelas) ?>)</small>
    </div>
    <div class="nav">
      <a href="student_dashboard.php">Dashboard</a>
      <a href="upload_tugas.php">Upload Tugas</a>
      <a href="ulangan.php">Ulangan Harian</a>
      <a href="logout.php" class="btn danger">Keluar</a>
    </div>
  </div>
</div>

<div class="card">
  <table class="table">
    <tr>
      <th>No</th>
      <th>Nama Penugasan</th>
      <th>Status</th>
      <th>Nilai</th>
    </tr>
    <?php 
    $no = 1;
    while($row = $result->fetch_assoc()): 
        $status = $row['nilai'] !== null ? "✅ Sudah Dikerjakan" : "❌ Belum Dikerjakan";
        $nilai = $row['nilai'] !== null ? $row['nilai'] : "-";
    ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= htmlspecialchars($row['nama_tugas']) ?></td>
      <td><?= $status ?></td>
      <td><?= $nilai ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

</body>
</html>
