<?php
require_once 'inc_config.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $q = $conn->query("SELECT * FROM users WHERE username = '$username' LIMIT 1");
    if ($q && $q->num_rows) {
        $u = $q->fetch_assoc();
        // demo: password plain (produksi gunakan password_hash & password_verify)
        if ($password === $u['password']) {
            $_SESSION['user'] = $u;
            if ($u['role'] === 'admin') {
                header('Location: admin_dashboard.php');
            } else {
                header('Location: student_dashboard.php');
            }
            exit;
        } else {
            $msg = '⚠ Password salah';
        }
    } else {
        $msg = '⚠ Username tidak ditemukan';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login - APLIKASI PEMBELAJARAN ASMIN MAULANA</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

    * {
      box-sizing: border-box;
    }
    body, html {
      margin: 0; padding: 0; height: 100%;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #11998e, #38ef7d);
      display: flex;
      justify-content: center;
      align-items: center;
      color: #fff;
    }
    .login-card {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(12px);
      border-radius: 20px;
      padding: 40px 50px;
      max-width: 380px;
      width: 100%;
      box-shadow: 0 12px 40px rgba(0,0,0,0.25);
      text-align: center;
    }
    h2 {
      font-weight: 700;
      margin-bottom: 10px;
      font-size: 2.2rem;
      text-shadow: 1px 1px 6px rgba(0,0,0,0.3);
    }
    h2 small {
      font-weight: 400;
      font-size: 1rem;
      color: #d3fbd8;
      display: block;
      margin-top: 6px;
      letter-spacing: 1.1px;
    }
    form {
      margin-top: 25px;
      text-align: left;
    }
    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      font-size: 0.95rem;
      color: #d9fdd3;
      text-shadow: 0 0 3px rgba(0,0,0,0.3);
    }
    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 12px 15px;
      margin-bottom: 20px;
      border: none;
      border-radius: 12px;
      font-size: 1rem;
      outline: none;
      background: rgba(255,255,255,0.3);
      color: #fff;
      box-shadow: inset 0 0 6px rgba(255,255,255,0.4);
      transition: background 0.3s ease;
    }
    input[type="text"]:focus,
    input[type="password"]:focus {
      background: rgba(255,255,255,0.5);
    }
    .btn {
      width: 100%;
      padding: 14px;
      background: #28a745;
      border: none;
      border-radius: 14px;
      font-size: 1.15rem;
      font-weight: 700;
      color: white;
      cursor: pointer;
      box-shadow: 0 6px 18px rgba(40,167,69,0.7);
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }
    .btn:hover,
    .btn:focus {
      background: #218838;
      box-shadow: 0 8px 22px rgba(33,136,56,0.85);
    }
    .alert {
      background: #e74c3c;
      color: white;
      padding: 12px 18px;
      border-radius: 10px;
      margin-bottom: 20px;
      font-weight: 600;
      text-align: center;
      box-shadow: 0 4px 15px rgba(231,76,60,0.7);
    }
    .small {
      font-size: 0.85rem;
      color: #c2f0d4;
      text-align: center;
      margin-top: 12px;
    }
  </style>
</head>
<body>
  <div class="card login-card" role="main" aria-label="Form login aplikasi pembelajaran Asmin Maulana">
    <h2>APLIKASI PEMBELAJARAN<br><small>ASMIN MAULANA</small></h2>
    
    <?php if ($msg): ?>
      <div class="alert" role="alert"><?= $msg ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
      <label for="username">Username</label>
      <input id="username" type="text" name="username" placeholder="Masukkan username" required autofocus>

      <label for="password">Password</label>
      <input id="password" type="password" name="password" placeholder="Masukkan password" required>

      <button type="submit" class="btn">Masuk</button>
    </form>

    <p class="small" aria-live="polite">
       <b>Username / password </b>: Nama Lengkap / 123
    </p>
  </div>
</body>
</html>
