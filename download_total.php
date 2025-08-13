<?php
require_once 'inc_config.php';
require_once 'inc_auth.php';

if (!is_logged_in() || $_SESSION['user']['role'] !== 'admin') { 
    header('Location: index.php'); 
    exit; 
}

// 1. Cek dan buat tabel quiz_results jika belum ada
$checkTable = $conn->query("SHOW TABLES LIKE 'quiz_results'");
if ($checkTable->num_rows == 0) {
    $createSQL = "CREATE TABLE quiz_results (
        student_id INT PRIMARY KEY,
        quiz_score FLOAT NOT NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $conn->query($createSQL);
} else {
    // 2. Cek kolom quiz_score
    $checkColumn = $conn->query("SHOW COLUMNS FROM quiz_results LIKE 'quiz_score'");
    if ($checkColumn->num_rows == 0) {
        $conn->query("ALTER TABLE quiz_results ADD COLUMN quiz_score FLOAT NOT NULL AFTER student_id");
    }
    // 3. Cek kolom updated_at
    $checkUpdatedAt = $conn->query("SHOW COLUMNS FROM quiz_results LIKE 'updated_at'");
    if ($checkUpdatedAt->num_rows == 0) {
        $conn->query("ALTER TABLE quiz_results ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
    }
}

$user = $_SESSION['user'];

// Ambil semua siswa
$students = $conn->query("SELECT id, name, class FROM users WHERE role='student'");

$rows = [];

while ($s = $students->fetch_assoc()) {
    $sid = $s['id'];

    // Hitung nilai ulangan harian siswa berdasarkan jawaban di quiz_answers
    $q = $conn->query("SELECT id, answer AS correct_answer, score FROM quiz_questions");
    $student_quiz_total = 0; 

    while ($qq = $q->fetch_assoc()) {
        // Ambil jawaban siswa untuk soal ini
        $stmt_ans = $conn->prepare("SELECT answer FROM quiz_answers WHERE student_id = ? AND question_id = ? LIMIT 1");
        $stmt_ans->bind_param("ii", $sid, $qq['id']);
        $stmt_ans->execute();
        $res_ans = $stmt_ans->get_result();

        $student_answer = ($res_ans->num_rows > 0) ? strtolower(trim($res_ans->fetch_assoc()['answer'])) : null;
        $correct_answer = strtolower(trim($qq['correct_answer']));
        $score_per_question = floatval($qq['score']);

        if ($student_answer !== null && $student_answer === $correct_answer) {
            $student_quiz_total += $score_per_question;
        }

        $stmt_ans->close();
    }

    // Simpan/update nilai ulangan harian ke quiz_results
    $stmt_check = $conn->prepare("SELECT 1 FROM quiz_results WHERE student_id = ?");
    $stmt_check->bind_param("i", $sid);
    $stmt_check->execute();
    $exists = $stmt_check->get_result()->num_rows > 0;
    $stmt_check->close();

    if ($exists) {
        $stmt_update = $conn->prepare("UPDATE quiz_results SET quiz_score = ?, updated_at = NOW() WHERE student_id = ?");
        $stmt_update->bind_param("di", $student_quiz_total, $sid);
        $stmt_update->execute();
        $stmt_update->close();
    } else {
        $stmt_insert = $conn->prepare("INSERT INTO quiz_results (student_id, quiz_score) VALUES (?, ?)");
        $stmt_insert->bind_param("id", $sid, $student_quiz_total);
        $stmt_insert->execute();
        $stmt_insert->close();
    }

    // Nilai tugas rata-rata (ambil dari assignment_scores)
    $stmt_task = $conn->prepare("SELECT AVG(score) AS avg_score FROM assignment_scores WHERE student_id = ?");
    $stmt_task->bind_param("i", $sid);
    $stmt_task->execute();
    $res_task = $stmt_task->get_result();
    $avg_task = $res_task->fetch_assoc()['avg_score'];
    $stmt_task->close();
    $avg_task = $avg_task === null ? 0 : floatval($avg_task);

    // Hitung nilai total (rata-rata antara nilai ulangan harian dan nilai tugas)
    $final_score = ($student_quiz_total + $avg_task) / 2;

    $rows[] = [
        'id'     => $sid,
        'name'   => $s['name'],
        'class'  => $s['class'],
        'quiz'   => $student_quiz_total,
        'task'   => $avg_task,
        'final'  => $final_score
    ];
}

// Fitur download CSV
if (isset($_GET['download']) && $_GET['download'] == 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="nilai_total_asli.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Nama', 'Kelas', 'Nilai Ulangan Harian (Skor Asli)', 'Nilai Tugas (Avg)', 'Nilai Total']);
    foreach ($rows as $r) {
        fputcsv($out, [
            $r['name'],
            $r['class'],
            round($r['quiz'], 2),
            round($r['task'], 2),
            round($r['final'], 2)
        ]);
    }
    fclose($out);
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Nilai Total Siswa</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

  body {
    margin: 0; padding: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #11998e, #38ef7d);
    min-height: 100vh;
    color: #fff;
  }
  .container {
    max-width: 1000px;
    margin: 40px auto 60px;
    background: rgba(0,0,0,0.3);
    border-radius: 16px;
    padding: 30px 40px;
    box-shadow: 0 12px 36px rgba(0,0,0,0.3);
    backdrop-filter: blur(6px);
  }
  h3 {
    font-weight: 700;
    font-size: 2.6rem;
    margin-bottom: 30px;
    text-shadow: 1px 1px 5px rgba(0,0,0,0.5);
  }
  a.btn {
    display: inline-block;
    background: #0f5132;
    color: #fff;
    padding: 12px 28px;
    border-radius: 30px;
    font-weight: 600;
    text-decoration: none;
    box-shadow: 0 6px 20px rgba(15,81,50,0.8);
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    margin-bottom: 30px;
  }
  a.btn:hover, a.btn:focus {
    background: #198754;
    box-shadow: 0 8px 28px rgba(25,135,84,0.9);
  }
  table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 12px;
    font-size: 1.1rem;
    font-weight: 600;
    color: #d9fdd3;
    text-shadow: 0 0 4px rgba(0,0,0,0.4);
  }
  thead tr {
    background: #0f5132;
    border-radius: 16px;
    box-shadow: 0 6px 20px rgba(15,81,50,0.9);
  }
  thead th {
    padding: 14px 28px;
    text-align: left;
  }
  tbody tr {
    background: #1e7e34;
    border-radius: 16px;
    box-shadow: 0 3px 10px rgba(30,126,52,0.7);
    transition: background-color 0.3s ease;
  }
  tbody tr:hover {
    background: #28a745;
    box-shadow: 0 6px 22px rgba(40,167,69,0.9);
  }
  tbody td {
    padding: 14px 28px;
    vertical-align: middle;
  }
  tbody td:last-child {
    font-weight: 700;
    color: #fff;
  }
  @media (max-width: 800px) {
    .container {
      margin: 20px 10px 40px;
      padding: 20px 25px;
    }
    h3 {
      font-size: 2rem;
    }
    table thead {
      display: none;
    }
    table, tbody, tr, td {
      display: block;
      width: 100%;
    }
    tbody tr {
      margin-bottom: 20px;
      border-radius: 14px;
      padding: 18px 20px;
      box-shadow: 0 6px 20px rgba(40,167,69,0.6);
      background: #198754;
    }
    tbody td {
      padding: 10px 14px;
      text-align: right;
      position: relative;
      font-weight: 600;
      border-bottom: 1px solid rgba(255,255,255,0.3);
    }
    tbody td:last-child {
      border-bottom: 0;
      text-align: right;
      font-weight: 700;
    }
    tbody td::before {
      content: attr(data-label);
      float: left;
      font-weight: 700;
      text-transform: uppercase;
      color: #d9fdd3;
    }
  }
</style>
</head>
<body>
<div class="container" role="main">
  <a href="admin_dashboard.php" class="btn" aria-label="Kembali ke dashboard admin">← Kembali</a>
  <h3>Nilai Ulangan Harian (Skor Asli), Tugas, dan Total</h3>
  <table role="table" aria-label="Tabel nilai total siswa">
    <thead>
      <tr>
        <th>#</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Nilai Ulangan Harian (Skor Asli)</th>
        <th>Nilai Tugas (Avg)</th>
        <th>Nilai Total (Rata-rata)</th>
      </tr>
    </thead>
    <tbody>
      <?php $i=1; foreach ($rows as $r): ?>
      <tr>
        <td data-label="#"><?= $i++ ?></td>
        <td data-label="Nama"><?= htmlspecialchars($r['name']) ?></td>
        <td data-label="Kelas"><?= htmlspecialchars($r['class']) ?></td>
        <td data-label="Nilai Ulangan Harian (Skor Asli)"><?= round($r['quiz'], 2) ?></td>
        <td data-label="Nilai Tugas (Avg)"><?= round($r['task'], 2) ?></td>
        <td data-label="Nilai Total (Rata-rata)"><?= round($r['final'], 2) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <a class="btn" href="?download=csv" aria-label="Unduh nilai total siswa dalam format CSV">Unduh Nilai Total (CSV)</a>
</div>
</body>
</html>
