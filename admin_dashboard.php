<?php
require_once 'inc_config.php';
require_once 'inc_auth.php';
if(!is_logged_in() || $_SESSION['user']['role'] !== 'admin'){ header('Location: index.php'); exit; }
$user = $_SESSION['user'];

// update profile photo
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo'])){
    $f = $_FILES['photo'];
    if($f['error']===0){
        $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
        $fn = 'profile_admin_'.time().'.'.$ext;
        if(!is_dir('uploads')) mkdir('uploads',0777,true);
        move_uploaded_file($f['tmp_name'], 'uploads/'.$fn);
        $conn->query("UPDATE users SET photo = '".$conn->real_escape_string($fn)."' WHERE id = ".$user['id']);
        // refresh session
        $q = $conn->query("SELECT * FROM users WHERE id = ".$user['id']);
        $_SESSION['user'] = $q->fetch_assoc();
        header('Location: admin_dashboard.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin Dashboard - Asmin Maulana</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

  * {
    box-sizing: border-box;
  }
  body {
    margin: 0; padding: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #f0f0f5;
  }
  .container {
    max-width: 950px;
    background: #1e1e2f;
    margin: 50px auto;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    padding: 40px 50px;
  }
  .header {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    align-items: center;
    margin-bottom: 40px;
  }
  .header-left {
    flex: 1 1 65%;
    min-width: 280px;
  }
  .header-left h2 {
    font-weight: 700;
    font-size: 2.8rem;
    margin-bottom: 18px;
    letter-spacing: 1px;
    color: #f0f0f5;
    text-shadow: 0 2px 6px rgba(118,75,162,0.7);
  }
  nav.nav {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
  }
  nav.nav a {
    background: #764ba2;
    color: #f0f0f5;
    text-decoration: none;
    padding: 12px 22px;
    border-radius: 12px;
    font-weight: 600;
    box-shadow: 0 4px 10px rgba(118,75,162,0.4);
    transition: all 0.3s ease;
    user-select: none;
  }
  nav.nav a:hover,
  nav.nav a:focus {
    background: #8e5fd9;
    box-shadow: 0 6px 20px rgba(142,95,217,0.6);
    transform: translateY(-3px);
  }

  .header-right {
    text-align: center;
    min-width: 180px;
  }
  .user-photo {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #764ba2;
    box-shadow: 0 4px 15px rgba(0,0,0,0.5);
    margin-bottom: 12px;
    transition: transform 0.3s ease;
  }
  .user-photo:hover {
    transform: scale(1.07);
    box-shadow: 0 6px 25px rgba(118,75,162,0.8);
  }
  .small {
    font-weight: 600;
    color: #d1c4e9;
    word-wrap: break-word;
    font-size: 1rem;
    line-height: 1.3;
  }

  hr {
    border: none;
    border-top: 1px solid #433d66;
    margin: 40px 0;
  }

  h3 {
    font-weight: 700;
    font-size: 1.8rem;
    margin-bottom: 24px;
    color: #b39ddb;
    text-shadow: 0 1px 3px rgba(118,75,162,0.8);
  }

  form {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    align-items: center;
  }
  input[type="file"] {
    flex: 1 1 auto;
    padding: 12px 14px;
    font-size: 1.1rem;
    border-radius: 12px;
    border: none;
    background: #3f3d56;
    color: #f0f0f5;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }
  input[type="file"]::-webkit-file-upload-button {
    cursor: pointer;
  }
  input[type="file"]:hover,
  input[type="file"]:focus {
    background-color: #5a57a1;
    outline: none;
  }
  .btn {
    flex-shrink: 0;
    background: linear-gradient(45deg, #8e5fd9, #764ba2);
    border: none;
    color: #f0f0f5;
    font-size: 1.15rem;
    font-weight: 700;
    padding: 14px 36px;
    border-radius: 18px;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(142,95,217,0.7);
    transition: all 0.3s ease;
    user-select: none;
  }
  .btn:hover,
  .btn:focus {
    background: linear-gradient(45deg, #a381e2, #8e5fd9);
    box-shadow: 0 10px 28px rgba(142,95,217,0.9);
    transform: translateY(-4px);
  }

  /* Responsive */
  @media (max-width: 650px) {
    .header {
      flex-direction: column;
      align-items: center;
      gap: 30px;
      text-align: center;
    }
    .header-left, .header-right {
      flex: none;
      width: 100%;
    }
    nav.nav {
      justify-content: center;
    }
    form {
      flex-direction: column;
      align-items: stretch;
    }
    input[type="file"], .btn {
      width: 100%;
    }
  }
</style>
</head>
<body>
  <div class="container" role="main">
    <div class="header">
      <div class="header-left">
        <h2>DASHBOARD ADMIN</h2>
        <nav class="nav" aria-label="Menu navigasi admin">
          <a href="admin_students.php">Database Siswa</a>
          <a href="admin_assignments.php">Penugasan</a>
          <a href="admin_grading.php">Pengecekan Nilai</a>
          <a href="admin_quiz.php">Ulangan Harian</a>
          <a href="download_total.php">Unduh Nilai Total</a>
          <a href="logout.php">Keluar</a>
        </nav>
      </div>
      <div class="header-right">
        <img src="<?= isset($user['photo']) && $user['photo'] ? 'uploads/'.$user['photo'] : 'https://via.placeholder.com/100' ?>" alt="Foto Profil Admin" class="user-photo" />
        <div class="small"><?=htmlspecialchars($user['name'])?><br><?=htmlspecialchars($user['username'])?></div>
      </div>
    </div>

    <hr>

    <h3>Ubah Foto Profil Admin</h3>
    <form method="post" enctype="multipart/form-data" aria-label="Form upload foto profil admin">
      <input type="file" name="photo" accept="image/*" required aria-required="true" aria-describedby="fileHelp" />
      <button class="btn" type="submit">Simpan Foto</button>
    </form>
  </div>
</body>
</html>
