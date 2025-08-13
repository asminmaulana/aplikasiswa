<?php
require_once 'inc_config.php';
require_once 'inc_auth.php';
if (!is_logged_in() || $_SESSION['user']['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}
$user = $_SESSION['user'];

// Tambah soal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_question'])) {
    $question = $conn->real_escape_string($_POST['question']);
    $a = $conn->real_escape_string($_POST['a']);
    $b = $conn->real_escape_string($_POST['b']);
    $c = $conn->real_escape_string($_POST['c']);
    $d = $conn->real_escape_string($_POST['d']);
    $e = $conn->real_escape_string($_POST['e']);
    $answer = $conn->real_escape_string($_POST['answer']);
    $score = floatval($_POST['score']);
    $conn->query("INSERT INTO quiz_questions 
                  (question, option_a, option_b, option_c, option_d, option_e, answer, score) 
                  VALUES ('$question','$a','$b','$c','$d','$e','$answer',$score)");
}

// Hapus soal
if (isset($_GET['delete_q'])) {
    $id = (int)$_GET['delete_q'];
    $conn->query("DELETE FROM quiz_questions WHERE id=$id");
    header('Location: admin_quiz.php');
    exit;
}

$questions = $conn->query("SELECT * FROM quiz_questions ORDER BY id ASC");
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Ulangan Harian</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

  * {
    box-sizing: border-box;
  }
  body {
    margin: 0; padding: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #667eea, #764ba2);
    min-height: 100vh;
    color: #fff;
  }
  .container {
    max-width: 960px;
    margin: 50px auto 60px;
    background: rgba(255,255,255,0.1);
    border-radius: 18px;
    padding: 30px 40px;
    box-shadow: 0 12px 40px rgba(0,0,0,0.3);
    backdrop-filter: blur(10px);
  }
  a.btn {
    display: inline-block;
    background: #5a3e99;
    color: white;
    padding: 12px 28px;
    border-radius: 30px;
    font-weight: 600;
    text-decoration: none;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    margin-bottom: 30px;
    box-shadow: 0 6px 20px rgba(90,62,153,0.7);
  }
  a.btn:hover, a.btn:focus {
    background: #462c7a;
    box-shadow: 0 8px 28px rgba(70,44,122,0.9);
  }

  h3 {
    margin-top: 0;
    margin-bottom: 25px;
    font-weight: 700;
    font-size: 2.6rem;
    color: #f3f4f6;
    text-shadow: 1px 1px 6px rgba(0,0,0,0.5);
  }

  form {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px 30px;
    margin-bottom: 40px;
  }
  form label {
    color: #e0e7ff;
    font-weight: 600;
    font-size: 1rem;
  }
  form textarea, form input {
    grid-column: span 2;
    padding: 12px 15px;
    border-radius: 12px;
    border: none;
    font-size: 1.1rem;
    font-weight: 500;
    color: #333;
    resize: vertical;
  }
  form textarea {
    min-height: 80px;
    grid-column: span 2;
  }
  form input[type="text"], form input[type="number"] {
    grid-column: span 1;
  }
  form input:focus, form textarea:focus {
    outline: none;
    box-shadow: 0 0 8px #a78bfa;
  }
  form button.btn {
    grid-column: span 2;
    background: #9f7aea;
    color: white;
    border: none;
    font-weight: 700;
    font-size: 1.2rem;
    padding: 14px 0;
    border-radius: 30px;
    cursor: pointer;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 6px 18px rgba(159,122,234,0.7);
  }
  form button.btn:hover, form button.btn:focus {
    background: #7c3aed;
    box-shadow: 0 8px 28px rgba(124,58,237,0.9);
  }

  table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 14px;
    font-size: 1.1rem;
    font-weight: 600;
    color: #f3f4f6;
    text-shadow: 0 0 3px rgba(0,0,0,0.5);
  }
  thead tr {
    background: #7c3aed;
    color: white;
    font-weight: 700;
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(124,58,237,0.8);
  }
  thead th {
    padding: 14px 24px;
    text-align: left;
  }
  tbody tr {
    background: #5b21b6;
    border-radius: 16px;
    box-shadow: 0 3px 10px rgba(88,50,159,0.6);
    transition: background-color 0.3s ease;
  }
  tbody tr:hover {
    background: #7c3aed;
    box-shadow: 0 6px 22px rgba(124,58,237,0.9);
  }
  tbody td {
    padding: 14px 24px;
    vertical-align: middle;
  }
  tbody td:last-child {
    text-align: center;
  }

  /* Responsive */
  @media (max-width: 700px) {
    .container {
      padding: 25px 20px 40px;
      margin: 30px auto 50px;
    }
    form {
      grid-template-columns: 1fr;
      gap: 20px;
    }
    form textarea, form input, form button {
      grid-column: span 1 !important;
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
      box-shadow: 0 6px 22px rgba(124,58,237,0.5);
      border-radius: 20px;
      background: #5b21b6;
      padding: 18px 24px;
    }
    tbody td {
      padding: 10px 14px;
      text-align: right;
      position: relative;
      font-weight: 600;
      border-bottom: 1px solid #9f7aea;
    }
    tbody td:last-child {
      border-bottom: 0;
      text-align: right;
    }
    tbody td::before {
      content: attr(data-label);
      float: left;
      font-weight: 700;
      color: #d8b4fe;
      text-transform: uppercase;
    }
  }
</style>
</head>
<body>
<div class="container">
  <a href="admin_dashboard.php" class="btn" aria-label="Kembali ke dashboard admin">← Kembali</a>
  <h3>Ulangan Harian (maks 50 soal)</h3>

  <form method="post" aria-label="Form tambah soal ulangan harian">
    <label for="question">Soal</label>
    <textarea id="question" name="question" required></textarea>

    <label for="a">Pilihan A</label>
    <input type="text" id="a" name="a" required>

    <label for="b">Pilihan B</label>
    <input type="text" id="b" name="b" required>

    <label for="c">Pilihan C</label>
    <input type="text" id="c" name="c">

    <label for="d">Pilihan D</label>
    <input type="text" id="d" name="d">

    <label for="e">Pilihan E</label>
    <input type="text" id="e" name="e">

    <label for="answer">Jawaban Benar (a/b/c/d/e)</label>
    <input type="text" id="answer" name="answer" maxlength="1" required>

    <label for="score">Skor (default 1)</label>
    <input type="number" id="score" name="score" value="1" step="0.1">

    <button class="btn" name="add_question" type="submit">Tambah Soal</button>
  </form>

  <h4>Daftar Soal</h4>
  <table role="table" aria-label="Daftar soal ulangan harian">
    <thead>
      <tr>
        <th>#</th>
        <th>Soal</th>
        <th>Jawaban</th>
        <th>Skor</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $i = 1; while ($q = $questions->fetch_assoc()): ?>
      <tr>
        <td data-label="#"><?= $i++ ?></td>
        <td data-label="Soal"><?= nl2br(htmlspecialchars($q['question'])) ?></td>
        <td data-label="Jawaban"><?= htmlspecialchars($q['answer']) ?></td>
        <td data-label="Skor"><?= htmlspecialchars($q['score']) ?></td>
        <td data-label="Aksi" style="text-align:center;">
          <a class="btn btn-danger" 
             href="?delete_q=<?= $q['id'] ?>" 
             onclick="return confirm('Yakin ingin menghapus soal ini?')">
             Hapus
          </a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
