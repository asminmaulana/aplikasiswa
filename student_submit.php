<?php
require_once 'inc_config.php';
require_once 'inc_auth.php';
if(!is_logged_in() || $_SESSION['user']['role'] !== 'student'){ header('Location: index.php'); exit; }
$user = $_SESSION['user'];

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file']) && isset($_POST['assignment_id'])){
    $aid = (int)$_POST['assignment_id'];
    $f = $_FILES['file'];
    if($f['error']===0){
        $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
        $fn = 'submission_'.$user['id'].'_'.$aid.'_'.time().'.'.$ext;
        if(!is_dir('uploads')) mkdir('uploads',0777,true);
        move_uploaded_file($f['tmp_name'], 'uploads/'.$fn);
        $ori = $conn->real_escape_string($f['name']);
        $conn->query("INSERT INTO student_submissions (student_id, assignment_id, filename, original_name) VALUES (".$user['id'].",$aid,'".$conn->real_escape_string($fn)."','$ori')");
        header('Location: student_submit.php');
        exit;
    }
}

$assignments = $conn->query("SELECT * FROM assignments ORDER BY id ASC");
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8" />
<title>Upload Penugasan</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

  * {
    box-sizing: border-box;
  }
  body, html {
    margin: 0; padding: 0; min-height: 100vh;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%);
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 40px 20px;
    color: #333;
  }
  .card {
    background: #fff;
    border-radius: 20px;
    max-width: 500px;
    width: 100%;
    padding: 40px 30px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
  }
  h3 {
    color: #185a9d;
    font-weight: 700;
    margin-bottom: 30px;
    font-size: 1.8rem;
    text-align: center;
  }
  label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #185a9d;
  }
  select, input[type="file"] {
    width: 100%;
    padding: 14px 18px;
    margin-bottom: 25px;
    font-size: 1rem;
    border-radius: 12px;
    border: 1.8px solid #43cea2;
    transition: border-color 0.3s ease;
  }
  select:focus, input[type="file"]:focus {
    outline: none;
    border-color: #185a9d;
    box-shadow: 0 0 10px #185a9d;
  }
  .btn {
    background-color: #185a9d;
    color: white;
    border: none;
    width: 100%;
    padding: 16px 0;
    font-size: 1.2rem;
    font-weight: 700;
    border-radius: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 6px 20px rgba(24, 90, 157, 0.6);
  }
  .btn:hover, .btn:focus {
    background-color: #0f3b6b;
    box-shadow: 0 10px 30px rgba(15, 59, 107, 0.8);
  }
  a.btn {
    text-align: center;
    display: inline-block;
    margin-bottom: 30px;
    background: #43cea2;
    box-shadow: 0 6px 20px rgba(67, 206, 162, 0.6);
    text-decoration: none;
  }
  a.btn:hover, a.btn:focus {
    background: #2e8864;
    box-shadow: 0 10px 30px rgba(46, 136, 100, 0.8);
  }
</style>
</head>
<body>
  <div class="card" role="main" aria-label="Halaman Upload Penugasan">
    <a href="student_dashboard.php" class="btn" style="margin-bottom: 30px;">Kembali</a>
    <h3>Upload Penugasan</h3>
    <form method="post" enctype="multipart/form-data" aria-label="Form upload tugas siswa">
      <label for="assignment_id">Pilih Penugasan</label>
      <select name="assignment_id" id="assignment_id" required>
        <?php while($a=$assignments->fetch_assoc()): ?>
          <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['title']) ?></option>
        <?php endwhile; ?>
      </select>

      <label for="file">Pilih File (foto, docx, pdf, excel)</label>
      <input type="file" name="file" id="file" required aria-required="true" />

      <button type="submit" class="btn">Kirim</button>
    </form>
  </div>
</body>
</html>
