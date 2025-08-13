<?php
require_once 'inc_config.php';
require_once 'inc_auth.php';
if(!is_logged_in() || $_SESSION['user']['role'] !== 'student'){ header('Location: index.php'); exit; }
$user = $_SESSION['user'];

// update profile photo
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo'])){
    $f = $_FILES['photo'];
    if($f['error']===0){
        $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
        $fn = 'profile_student_'.$user['id'].'_'.time().'.'.$ext;
        if(!is_dir('uploads')) mkdir('uploads',0777,true);
        move_uploaded_file($f['tmp_name'], 'uploads/'.$fn);
        $conn->query("UPDATE users SET photo = '".$conn->real_escape_string($fn)."' WHERE id = ".$user['id']);
        $q = $conn->query("SELECT * FROM users WHERE id = ".$user['id']);
        $_SESSION['user'] = $q->fetch_assoc();
        header('Location: student_dashboard.php');
        exit;
    }
}

$assignments = $conn->query("SELECT * FROM assignments ORDER BY id ASC");
$submissions = $conn->query("SELECT * FROM student_submissions WHERE student_id = ".$user['id']." ORDER BY submitted_at DESC");
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>DASHBOARD SISWA</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

  * {
    box-sizing: border-box;
  }
  body, html {
    margin: 0; padding: 0; min-height: 100vh;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
    color: #333;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 40px 20px;
  }
  .card {
    background: #fff;
    border-radius: 16px;
    max-width: 900px;
    width: 100%;
    padding: 30px 40px;
    box-shadow: 0 12px 36px rgba(0,0,0,0.18);
  }
  .header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    margin-bottom: 30px;
  }
  .header h2 {
    margin: 0;
    font-weight: 700;
    font-size: 2.2rem;
    color: #2575fc;
  }
  .header > div {
    text-align: right;
    min-width: 160px;
  }
  .user-photo {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    object-fit: cover;
    box-shadow: 0 0 12px rgba(37, 117, 252, 0.6);
    margin-bottom: 8px;
  }
  .small {
    font-size: 1rem;
    font-weight: 600;
    color: #555;
  }
  .nav {
    display: flex;
    gap: 18px;
    margin-bottom: 30px;
    flex-wrap: wrap;
  }
  .nav .btn {
    background-color: #2575fc;
    color: white;
    padding: 12px 26px;
    border-radius: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: background-color 0.3s ease;
    box-shadow: 0 8px 20px rgba(37, 117, 252, 0.3);
  }
  .nav .btn:hover,
  .nav .btn:focus {
    background-color: #194db3;
    box-shadow: 0 10px 30px rgba(25, 77, 179, 0.5);
  }
  hr {
    border: none;
    border-top: 1px solid #eee;
    margin: 30px 0;
  }
  h3 {
    color: #2575fc;
    margin-bottom: 20px;
    font-weight: 700;
  }
  form {
    display: flex;
    gap: 15px;
    align-items: center;
    flex-wrap: wrap;
    margin-bottom: 40px;
  }
  input[type="file"] {
    flex: 1 1 auto;
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid #ccc;
    font-size: 1rem;
  }
  input[type="file"]:focus {
    outline: none;
    border-color: #2575fc;
    box-shadow: 0 0 8px #2575fc;
  }
  .btn {
    flex-shrink: 0;
    background-color: #28a745;
    color: white;
    border: none;
    padding: 14px 30px;
    font-size: 1.1rem;
    font-weight: 700;
    border-radius: 14px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }
  .btn:hover, .btn:focus {
    background-color: #1e7e34;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 10px;
  }
  table th, table td {
    padding: 14px 18px;
    border-bottom: 1px solid #eee;
    text-align: left;
    font-size: 1rem;
  }
  table th {
    background-color: #2575fc;
    color: #fff;
    font-weight: 600;
  }
  table tr:hover {
    background-color: #f1f9ff;
  }
  a {
    color: #2575fc;
    text-decoration: none;
  }
  a:hover {
    text-decoration: underline;
  }

  @media (max-width: 640px) {
    .header {
      flex-direction: column;
      align-items: flex-start;
    }
    .header > div {
      text-align: left;
      margin-top: 15px;
      width: 100%;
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
  <div class="card" role="main" aria-label="Dashboard siswa aplikasi pembelajaran Asmin Maulana">
    <div class="header">
      <h2>DASHBOARD SISWA</h2>
      <div>
        <img src="<?= isset($user['photo']) && $user['photo'] ? 'uploads/'.$user['photo'] : 'https://via.placeholder.com/90' ?>" alt="Foto Profil Siswa" class="user-photo" />
        <div class="small"><?=htmlspecialchars($user['name'])?><br><?=htmlspecialchars($user['class'])?></div>
      </div>
    </div>

    <nav class="nav" aria-label="Navigasi utama siswa">
      <a href="student_submit.php" class="btn">Penugasan (Upload)</a>
      <a href="student_quiz.php" class="btn">Ulangan Harian</a>
      <a href="logout.php" class="btn">Keluar</a>
    </nav>

    <hr>

    <h3>Ubah Foto Profil</h3>
    <form method="post" enctype="multipart/form-data" aria-label="Form upload foto profil siswa">
      <input type="file" name="photo" accept="image/*" required aria-required="true" />
      <button class="btn" type="submit">Simpan</button>
    </form>

    <h4>Riwayat Pengiriman Tugas</h4>
    <table>
      <thead>
        <tr><th>#</th><th>File</th><th>Penugasan</th><th>Waktu</th></tr>
      </thead>
      <tbody>
      <?php $i=1; while($s=$submissions->fetch_assoc()): 
        $a = $conn->query("SELECT title FROM assignments WHERE id=".$s['assignment_id'])->fetch_assoc();
      ?>
        <tr>
          <td><?=$i++?></td>
          <td>
            <?php if($s['filename']): ?>
              <a href="uploads/<?=htmlspecialchars($s['filename'])?>" target="_blank" rel="noopener"><?=htmlspecialchars($s['original_name'])?></a>
            <?php else: ?>
              -
            <?php endif;?>
          </td>
          <td><?=htmlspecialchars($a['title'])?></td>
          <td><?=htmlspecialchars($s['submitted_at'])?></td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
