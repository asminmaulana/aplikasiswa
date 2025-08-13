<?php
require_once 'inc_config.php';
require_once 'inc_auth.php';
if(!is_logged_in() || $_SESSION['user']['role'] !== 'admin'){ header('Location: index.php'); exit; }
$user = $_SESSION['user'];

// simpan nilai
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_score'])){
    $student_id = (int)$_POST['student_id'];
    $assignment_id = (int)$_POST['assignment_id'];
    $score = floatval($_POST['score']);
    // upsert
    $q = $conn->query("SELECT id FROM assignment_scores WHERE student_id=$student_id AND assignment_id=$assignment_id LIMIT 1");
    if($q->num_rows){
        $r = $q->fetch_assoc();
        $conn->query("UPDATE assignment_scores SET score=$score, graded_at=NOW() WHERE id=".$r['id']);
    } else {
        $conn->query("INSERT INTO assignment_scores (student_id, assignment_id, score) VALUES ($student_id,$assignment_id,$score)");
    }
}

// ambil data submission untuk dinilai
$subs = $conn->query("SELECT ss.*, u.name AS student_name, a.title AS assignment_title, u.class FROM student_submissions ss 
  JOIN users u ON u.id = ss.student_id
  JOIN assignments a ON a.id = ss.assignment_id
  ORDER BY ss.submitted_at DESC");
$assignments = $conn->query("SELECT * FROM assignments ORDER BY id ASC");
$students = $conn->query("SELECT id,name FROM users WHERE role='student' ORDER BY name");
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Pengecekan Penugasan & Penilaian</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

  * {
    box-sizing: border-box;
  }
  body {
    margin: 0; padding: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #89f7fe 0%, #66a6ff 100%);
    min-height: 100vh;
    color: #222;
  }
  .container {
    max-width: 1000px;
    margin: 50px auto 70px;
    background: #ffffffdd;
    border-radius: 20px;
    padding: 30px 40px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    border: 5px solid #42a5f5;
  }

  a.btn {
    display: inline-block;
    background: #42a5f5;
    color: white;
    padding: 12px 28px;
    border-radius: 30px;
    font-weight: 700;
    text-decoration: none;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    margin-bottom: 30px;
    box-shadow: 0 6px 16px rgba(66,165,245,0.7);
  }
  a.btn:hover, a.btn:focus {
    background: #1e88e5;
    box-shadow: 0 8px 26px rgba(30,136,229,0.9);
  }

  h3 {
    margin-top: 0;
    margin-bottom: 25px;
    font-weight: 800;
    font-size: 2.4rem;
    color: #0d47a1;
    text-shadow: 1px 1px 3px rgba(255,255,255,0.9);
  }
  h4 {
    margin-top: 50px;
    margin-bottom: 18px;
    color: #1565c0;
    font-weight: 700;
    font-size: 1.6rem;
    text-shadow: 1px 1px 2px #bbdefb;
  }

  table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 14px;
    font-size: 1.1rem;
    font-weight: 600;
    color: #1a237e;
  }
  thead tr {
    background: #1e88e5;
    color: white;
    font-weight: 700;
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(30,136,229,0.6);
  }
  thead th {
    padding: 14px 28px;
    text-align: left;
  }
  tbody tr {
    background: #e3f2fd;
    border-radius: 16px;
    box-shadow: 0 3px 12px rgba(66,165,245,0.3);
    transition: background-color 0.3s ease;
  }
  tbody tr:hover {
    background: #bbdefb;
    box-shadow: 0 6px 22px rgba(66,165,245,0.6);
  }
  tbody td {
    padding: 16px 24px;
    vertical-align: middle;
  }

  form {
    display: flex;
    gap: 10px;
    align-items: center;
    margin: 0;
  }
  form input[type="number"] {
    width: 100px;
    padding: 8px 14px;
    border-radius: 12px;
    border: 2px solid #64b5f6;
    font-size: 1.1rem;
    font-weight: 600;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
  }
  form input[type="number"]:focus {
    outline: none;
    border-color: #1e88e5;
    box-shadow: 0 0 8px #1e88e5;
  }
  form button.btn {
    background: #1976d2;
    border: none;
    padding: 10px 26px;
    color: white;
    font-weight: 700;
    border-radius: 20px;
    cursor: pointer;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 6px 18px rgba(25,118,210,0.7);
  }
  form button.btn:hover, form button.btn:focus {
    background: #0d47a1;
    box-shadow: 0 8px 28px rgba(13,71,161,0.9);
  }

  a.file-link {
    color: #1565c0;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
  }
  a.file-link:hover, a.file-link:focus {
    color: #0d47a1;
    text-decoration: underline;
  }

  /* Responsive */
  @media (max-width: 700px) {
    .container {
      padding: 20px 20px 40px;
      margin: 20px auto 50px;
    }
    table thead tr {
      display: none;
    }
    table, tbody, tr, td {
      display: block;
      width: 100%;
    }
    tbody tr {
      margin-bottom: 20px;
      box-shadow: 0 6px 22px rgba(66,165,245,0.4);
      border-radius: 20px;
      background: #e3f2fd;
      padding: 18px 24px;
    }
    tbody td {
      padding: 10px 14px;
      text-align: right;
      position: relative;
      font-weight: 600;
      border-bottom: 1px solid #90caf9;
    }
    tbody td:last-child {
      border-bottom: 0;
    }
    tbody td::before {
      content: attr(data-label);
      float: left;
      font-weight: 700;
      color: #0d47a1;
      text-transform: uppercase;
    }
    form {
      flex-direction: column;
      gap: 8px;
      align-items: stretch;
    }
    form input[type="number"], form button.btn {
      width: 100%;
    }
    form button.btn {
      padding: 12px 0;
    }
  }
</style>
</head>
<body>
  <main class="container" role="main">
    <a href="admin_dashboard.php" class="btn" aria-label="Kembali ke dashboard admin">← Kembali</a>
    <h3>Pengecekan Penugasan & Penilaian</h3>

    <h4>Submission Siswa</h4>
    <table role="table" aria-label="Tabel submission siswa">
      <thead>
        <tr>
          <th scope="col">#</th>
          <th scope="col">Siswa</th>
          <th scope="col">Kelas</th>
          <th scope="col">Penugasan</th>
          <th scope="col">File</th>
          <th scope="col">Waktu</th>
          <th scope="col">Nilai</th>
        </tr>
      </thead>
      <tbody>
      <?php $i=1; while($r=$subs->fetch_assoc()): ?>
        <?php
          $sc = $conn->query("SELECT score FROM assignment_scores WHERE student_id=".$r['student_id']." AND assignment_id=".$r['assignment_id']." LIMIT 1");
          $cur_score = $sc->num_rows ? $sc->fetch_assoc()['score'] : '';
        ?>
        <tr>
          <td data-label="#"><?= $i++ ?></td>
          <td data-label="Siswa"><?= htmlspecialchars($r['student_name']) ?></td>
          <td data-label="Kelas"><?= htmlspecialchars($r['class']) ?></td>
          <td data-label="Penugasan"><?= htmlspecialchars($r['assignment_title']) ?></td>
          <td data-label="File">
            <?php if($r['filename']): ?>
              <a href="uploads/<?= htmlspecialchars($r['filename']) ?>" target="_blank" class="file-link"><?= htmlspecialchars($r['original_name']) ?></a>
            <?php else: ?>
              -
            <?php endif; ?>
          </td>
          <td data-label="Waktu"><?= $r['submitted_at'] ?></td>
          <td data-label="Nilai">
            <form method="post" aria-label="Form nilai penugasan siswa <?= htmlspecialchars($r['student_name']) ?>">
              <input type="number" step="0.1" name="score" value="<?= $cur_score ?>" placeholder="Nilai" min="0" max="100" aria-label="Input nilai" />
              <input type="hidden" name="student_id" value="<?= $r['student_id'] ?>" />
              <input type="hidden" name="assignment_id" value="<?= $r['assignment_id'] ?>" />
              <button class="btn" name="save_score" type="submit">Simpan</button>
            </form>
          </td>
        </tr>
      <?php endwhile;?>
      </tbody>
    </table>
  </main>
</body>
</html>
