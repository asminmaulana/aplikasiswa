<?php
require_once 'inc_config.php';
require_once 'inc_auth.php';

// Pastikan admin login
if (!is_logged_in() || $_SESSION['user']['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Buat CSRF token jika belum ada
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$user = $_SESSION['user'];

// Tambah siswa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_student'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $username = $conn->real_escape_string($_POST['username']);
    $class = $conn->real_escape_string($_POST['class']);
    $password = $conn->real_escape_string($_POST['password']); // jangan lupa hash password di production!
    $conn->query("INSERT INTO users (name, username, password, role, class) 
                  VALUES ('$name','$username','$password','student','$class')");
}

// Hapus siswa (dengan validasi CSRF token)
if (
    isset($_GET['delete_student']) &&
    isset($_GET['token']) &&
    hash_equals($_SESSION['csrf_token'], $_GET['token'])
) {
    $id = (int)$_GET['delete_student'];
    $conn->query("DELETE FROM users WHERE id = $id AND role='student'");
    header('Location: admin_students.php');
    exit;
}

$students = $conn->query("SELECT * FROM users WHERE role='student' ORDER BY id DESC");
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Database Siswa - Admin</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

  * {
    box-sizing: border-box;
  }
  body {
    margin: 0; padding: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
    color: #222;
    min-height: 100vh;
  }
  .container {
    max-width: 900px;
    margin: 50px auto 60px;
    background: #fff;
    border-radius: 20px;
    padding: 35px 45px;
    box-shadow: 0 12px 36px rgba(0,0,0,0.15);
    border: 5px solid #ffd47f;
  }
  a.btn {
    display: inline-block;
    background: #ff6f61;
    color: white;
    padding: 12px 24px;
    border-radius: 30px;
    font-weight: 700;
    text-decoration: none;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    margin-bottom: 28px;
    box-shadow: 0 6px 12px rgba(255,111,97,0.5);
  }
  a.btn:hover, a.btn:focus {
    background: #e85b4c;
    box-shadow: 0 8px 24px rgba(232,91,76,0.7);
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
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px 32px;
    align-items: center;
  }
  form label {
    font-weight: 700;
    color: #d84315;
    letter-spacing: 0.03em;
    font-size: 1rem;
    text-transform: uppercase;
  }
  form input[type="text"],
  form input[type="password"] {
    padding: 14px 16px;
    border-radius: 15px;
    border: 2px solid #ffab91;
    font-size: 1.1rem;
    font-weight: 500;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
  }
  form input[type="text"]:focus,
  form input[type="password"]:focus {
    outline: none;
    border-color: #ff5722;
    box-shadow: 0 0 8px #ff5722;
  }
  form button.btn {
    grid-column: 1 / -1;
    justify-self: start;
    background: #ff6f61;
    padding: 14px 40px;
    font-size: 1.3rem;
    border: none;
    color: white;
    font-weight: 800;
    border-radius: 30px;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(255,111,97,0.7);
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
  }
  form button.btn:hover,
  form button.btn:focus {
    background: #e85b4c;
    box-shadow: 0 10px 30px rgba(232,91,76,0.8);
  }

  table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 8px;
    margin-top: 10px;
    font-size: 1.1rem;
    font-weight: 600;
    color: #4e342e;
  }
  table thead tr {
    background: #ff7043;
    color: white;
    font-weight: 700;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(255,112,67,0.5);
  }
  table th, table td {
    padding: 14px 20px;
    text-align: left;
  }
  table tbody tr {
    background: #ffe0b2;
    border-radius: 15px;
    box-shadow: 0 2px 8px rgba(255,176,64,0.3);
    transition: background-color 0.3s ease;
  }
  table tbody tr:hover {
    background: #ffd180;
    box-shadow: 0 4px 16px rgba(255,176,64,0.6);
  }
  .btn-danger {
    background-color: #d32f2f;
    color: white;
    padding: 8px 18px;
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
  @media (max-width: 650px) {
    form {
      grid-template-columns: 1fr;
    }
    form button.btn {
      width: 100%;
      justify-self: stretch;
    }
  }
</style>
</head>
<body>
  <main class="container" role="main">
    <a href="admin_dashboard.php" class="btn" aria-label="Kembali ke dashboard admin">← Kembali</a>
    <h3>Database Siswa</h3>

    <form method="post" aria-label="Form tambah siswa">
      <label for="name">Nama</label>
      <input type="text" name="name" id="name" required autocomplete="off" />

      <label for="username">Username</label>
      <input type="text" name="username" id="username" required autocomplete="off" />

      <label for="class">Kelas</label>
      <input type="text" name="class" id="class" autocomplete="off" />

      <label for="password">Password</label>
      <input type="password" name="password" id="password" required autocomplete="new-password" />

      <button class="btn" name="add_student" type="submit">Simpan</button>
    </form>

    <h4>Daftar Siswa</h4>
    <table role="table" aria-label="Tabel daftar siswa">
      <thead>
        <tr>
          <th scope="col">#</th>
          <th scope="col">Nama</th>
          <th scope="col">Username</th>
          <th scope="col">Kelas</th>
          <th scope="col">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $i=1; while($r=$students->fetch_assoc()): ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><?= htmlspecialchars($r['name']) ?></td>
          <td><?= htmlspecialchars($r['username']) ?></td>
          <td><?= htmlspecialchars($r['class']) ?></td>
          <td>
            <a class="btn-danger" 
               href="?delete_student=<?= $r['id'] ?>&token=<?= $_SESSION['csrf_token'] ?>" 
               onclick="return confirm('Yakin ingin menghapus siswa ini?')"
               aria-label="Hapus siswa <?= htmlspecialchars($r['name']) ?>">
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
