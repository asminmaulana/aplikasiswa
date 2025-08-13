<?php
require_once 'inc_config.php';
require_once 'inc_auth.php';

if (!is_logged_in() || $_SESSION['user']['role'] !== 'student') {
    header('Location: index.php');
    exit;
}

$user = $_SESSION['user'];

// Ambil semua soal dari database
$questions = [];
$result = $conn->query("SELECT * FROM quiz_questions ORDER BY id ASC");
while ($row = $result->fetch_assoc()) {
    $questions[] = $row;
}

$totalQuestions = count($questions);

// Ambil nomor soal dari URL (default 1)
$currentIndex = isset($_GET['q']) ? intval($_GET['q']) : 1;
if ($currentIndex < 1) $currentIndex = 1;
if ($currentIndex > $totalQuestions) {
    // Jika sudah melewati soal terakhir, redirect ke dashboard atau halaman selesai
    header('Location: student_dashboard.php');
    exit;
}

$currentQuestion = $questions[$currentIndex - 1];

// Proses submit jawaban
$submitted = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['answer'])) {
    $submitted = true;
    $qid = $currentQuestion['id'];
    $student_answer = $conn->real_escape_string($_POST['answer']);

    // Simpan atau update jawaban siswa
    $check = $conn->query("SELECT id FROM quiz_answers WHERE student_id={$user['id']} AND question_id=$qid");
    if ($check->num_rows > 0) {
        $row = $check->fetch_assoc();
        $conn->query("UPDATE quiz_answers SET answer='$student_answer', answered_at=NOW() WHERE id={$row['id']}");
    } else {
        $conn->query("INSERT INTO quiz_answers (student_id, question_id, answer) VALUES ({$user['id']}, $qid, '$student_answer')");
    }

    // Setelah submit, redirect ke soal berikutnya (jika ada)
    $nextIndex = $currentIndex + 1;
    if ($nextIndex <= $totalQuestions) {
        header("Location: ulangan.php?q=$nextIndex");
        exit;
    } else {
        // Jika soal terakhir, redirect ke dashboard (atau halaman selesai)
        header("Location: student_dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Ulangan Harian - Soal <?= $currentIndex ?></title>
<style>
  /* Reset dan font */
  * {
    box-sizing: border-box;
  }
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f0f4f8;
    margin: 0; padding: 0;
    color: #333;
  }
  .container {
    max-width: 700px;
    margin: 40px auto;
    background: white;
    padding: 30px 40px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
  }
  h2 {
    margin-bottom: 30px;
    color: #2c3e50;
    font-weight: 700;
    font-size: 1.8rem;
    text-align: center;
  }
  form p.question {
    font-weight: 600;
    font-size: 1.2rem;
    margin-bottom: 20px;
    line-height: 1.4;
  }
  .options label {
    display: block;
    background: #ecf0f1;
    padding: 14px 18px;
    border-radius: 8px;
    margin-bottom: 12px;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.3s ease;
    user-select: none;
  }
  .options label:hover {
    background: #d0d7de;
  }
  input[type="radio"] {
    margin-right: 12px;
    transform: scale(1.3);
    vertical-align: middle;
    cursor: pointer;
  }
  button[type="submit"] {
    display: block;
    width: 100%;
    background-color: #27ae60;
    color: white;
    font-size: 1.1rem;
    padding: 15px 0;
    border: none;
    border-radius: 10px;
    font-weight: 700;
    cursor: pointer;
    margin-top: 30px;
    box-shadow: 0 6px 10px rgba(39, 174, 96, 0.4);
    transition: background-color 0.3s ease;
  }
  button[type="submit"]:hover {
    background-color: #219150;
  }
  .back-link {
    display: block;
    margin-top: 25px;
    text-align: center;
    text-decoration: none;
    color: #3498db;
    font-weight: 600;
  }
  .back-link:hover {
    text-decoration: underline;
  }
  /* Responsive */
  @media (max-width: 480px) {
    .container {
      margin: 20px 15px;
      padding: 20px 20px;
    }
    h2 {
      font-size: 1.5rem;
    }
    button[type="submit"] {
      font-size: 1rem;
      padding: 12px 0;
    }
  }
</style>
</head>
<body>
  <div class="container">
    <h2>Ulangan Harian - Soal <?= $currentIndex ?> dari <?= $totalQuestions ?></h2>

    <form method="post">
      <p class="question"><?= htmlspecialchars($currentQuestion['question']) ?></p>
      <div class="options">
        <label>
          <input type="radio" name="answer" value="a" required>
          A. <?= htmlspecialchars($currentQuestion['option_a']) ?>
        </label>
        <label>
          <input type="radio" name="answer" value="b">
          B. <?= htmlspecialchars($currentQuestion['option_b']) ?>
        </label>
        <?php if ($currentQuestion['option_c']): ?>
          <label>
            <input type="radio" name="answer" value="c">
            C. <?= htmlspecialchars($currentQuestion['option_c']) ?>
          </label>
        <?php endif; ?>
        <?php if ($currentQuestion['option_d']): ?>
          <label>
            <input type="radio" name="answer" value="d">
            D. <?= htmlspecialchars($currentQuestion['option_d']) ?>
          </label>
        <?php endif; ?>
        <?php if ($currentQuestion['option_e']): ?>
          <label>
            <input type="radio" name="answer" value="e">
            E. <?= htmlspecialchars($currentQuestion['option_e']) ?>
          </label>
        <?php endif; ?>
      </div>

      <button type="submit">Simpan Jawaban & Lanjutkan</button>
    </form>

    <a href="student_dashboard.php" class="back-link">← Kembali ke Dashboard</a>
  </div>
</body>
</html>
