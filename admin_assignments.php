<?php
require_once 'inc_config.php';
require_once 'inc_auth.php';
if (!is_logged_in() || $_SESSION['user']['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}
$user = $_SESSION['user'];

// tambah assignment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_assignment'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $conn->query("INSERT INTO assignments (title) VALUES ('$title')");
}

// hapus assignment
if (isset($_GET['delete_assignment'])) {
    $id = (int)$_GET['delete_assignment'];
    $conn->query("DELETE FROM assignments WHERE id = $id");
    header('Location: admin_assignments.php');
    exit;
}

$assignments = $conn->query("SELECT * FROM assignments ORDER BY id ASC");
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Penugasan Admin - Asmin Maulana</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

  * {
    box-sizing: border-box;
  }
  body {
    margin: 0; padding: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
    min-height: 100vh;
    color: #3e2723;
  }
  .container {
    max-width: 900px;
    margin: 50px auto 60px;
    background: #fff8f5;
    border-radius: 20px;
    padding: 35px 45px;
    box-shadow: 0 12px 36px rgba(0,0,0,0.12);
    border: 5px solid #ff7043;
  }

  a.btn {
    display: inline-block;
    background: #ff7043;
    color: white;
    padding: 12px 28px;
    border-radius: 30px;
    font-weight: 700;
    text-decoration: none;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    margin-bottom: 28px;
    box-shadow: 0 6px 14px rgba(255,112,67,0.6);
  }
  a.btn:hover, a.btn:focus {
    background: #e64a19;
    box-shadow: 0 8px 24px rgba(230,74,25,0.8);
  }

  h3 {
    margin-top: 0;
    margin-bottom: 24px;
    font-weight: 800;
    font-size: 2.3rem;
    color: #d84315;
    text-shadow: 1px 1px 4px rgba(255,255,255,0.7);
  }
  h4 {
    margin-top: 50px;
    margin-bottom: 18px;
    color: #bf360c;
    font-weight: 700;
    font-size: 1.5rem;
    text-shadow: 1px 1px 2px #fbe9e7;
  }

  form {
    display: flex;
    flex-wrap: wrap;
    gap: 16px 30px;
    align-items: center;
  }
  form label {
    flex: 0 0 130px;
    font-weight: 700;
    color: #d84315;
    font-size: 1.1rem;
    text-transform: uppercase;
  }
  form input[type="text"] {
    flex: 1 1 auto;
    padding: 14px 20px;
    border-radius: 15px;
    border: 2px solid #ffab91;
    font-size: 1.1rem;
    font-weight: 500;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
  }
  form input[type="text"]:focus {
    outline: none;
    border-color: #ff5722;
    box-shadow: 0 0 8px #ff5722;
  }
  form button.btn {
    flex-shrink: 0;
    background: #ff7043;
    padding: 14px 44px;
    font-size: 1.3rem;
    border: none;
    color: white;
    font-weight: 800;
    border-radius: 30px;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(255,112,67,0.7);
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
  }
  form button.btn:hover,
  form button.btn:focus {
    background: #e64a19;
    box-shadow: 0 10px 30px rgba(230,74,25,0.8);
  }

  table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 10px;
    margin-top: 12px;
    font-size: 1.15rem;
    font-weight: 600;
    color: #4e342e;
  }
  table thead tr {
    background: #ff7043;
    color: white;
    font-weight: 700;
    border-radius: 12px;
    box-shadow: 0 4px 14px rgba(255,112,67,0.5);
  }
  table th, table td {
    padding: 16px 24px;
    text-align: left;
  }
  table tbody tr {
    background: #fff3e0;
    border-radius: 16px;
    box-shadow: 0 2px 10px rgba(255,176,64,0.3);
    transition: background-color 0.3s ease;
  }
  table tbody tr:hover {
    background: #ffe0b2;
    box-shadow: 0 4px 18px rgba(255,176,64,0.6);
  }
  .btn-danger {
    background-color: #d32f2f;
    color: white;
    padding: 8px 22px;
    border-radius: 20px;
    text-decoration: none;
    font-weight: 700;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    user-select: none;
    box-shadow: 0 4px 12px rgba(211,47,47,0.6);
  }
  .btn-danger:hover {
    background-color: #9a1b1b;
    box-shadow: 0 6px 20px rgba(154,27,27,0.8);
  }

  /* Responsive */
  @media (max-width: 600px) {
    form {
      flex-direction: column;
    }
    form label, form input[type="text"], form button.btn {
      width: 100%;
      flex: none;
    }
    form button.btn {
      padding: 14px 0;
      margin-top: 12px;
    }
  }
</style>
</head>
<body>
  <main class="container" role="main">
    <a href="admin_dashboard.php" class="btn" aria-label="Kembali ke dashboard admin">← Kembali</a>
    <h3>Penugasan (maks 10)</h3>

    <form method="post" aria-label="Form tambah penugasan">
      <label for="title">Nama Penugasan</label>
      <input type="text" id="title" name="title" required maxlength="255" autocomplete="off" />
      <button class="btn" name="add_assignment" type="submit">Simpan</button>
    </form>

    <h4>Daftar Penugasan</h4>
    <table role="table" aria-label="Tabel daftar penugasan">
      <thead>
        <tr>
          <th scope="col">#</th>
          <th scope="col">Judul</th>
          <th scope="col">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $i = 1; while ($a = $assignments->fetch_assoc()): ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><?= htmlspecialchars($a['title']) ?></td>
          <td>
            <a class="btn-danger" 
               href="?delete_assignment=<?= $a['id'] ?>" 
               onclick="return confirm('Yakin ingin menghapus penugasan ini?')"
               aria-label="Hapus penugasan <?= htmlspecialchars($a['title']) ?>">
               Hapus
            </a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </main>
</body>
</html>
