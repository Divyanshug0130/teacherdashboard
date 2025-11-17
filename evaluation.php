<?php
session_start();
require_once __DIR__ . '/../config.php';
require_login();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare(
      'INSERT INTO evaluations(internship_id,score_technical,score_report,score_punctuality,remarks)
       VALUES (?,?,?,?,?)
       ON DUPLICATE KEY UPDATE
         score_technical=VALUES(score_technical),
         score_report=VALUES(score_report),
         score_punctuality=VALUES(score_punctuality),
         remarks=VALUES(remarks)'
    );
    $stmt->bind_param(
        'iiiis',
        $_POST['internship_id'],
        $_POST['score_technical'],
        $_POST['score_report'],
        $_POST['score_punctuality'],
        $_POST['remarks']
    );
    $msg = $stmt->execute() ? 'Evaluation saved.' : 'Error saving evaluation.';
}

$rows = $conn->query(
  'SELECT e.*, i.company, i.title
     FROM evaluations e
     JOIN internships i ON i.id=e.internship_id
    ORDER BY e.evaluated_at DESC'
);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Evaluations • IMS</title>
<link rel="stylesheet" href="/teacher_dashboard/assets/style.css">
</head>
<body>
<?php include '_navbar.php'; ?>
<div class="page">
  <div class="card">
    <h2>Add / Update Evaluation</h2>
    <?php if ($msg): ?><div class="alert ok"><?php echo e($msg); ?></div><?php endif; ?>
    <form method="post">
      <div class="form-row">
        <div>
          <label>Internship ID</label>
          <input class="input" type="number" name="internship_id" required>
        </div>
        <div>
          <label>Technical (0–50)</label>
          <input class="input" type="number" min="0" max="50" name="score_technical" required>
        </div>
      </div>
      <div class="form-row mt-2">
        <div>
          <label>Report (0–30)</label>
          <input class="input" type="number" min="0" max="30" name="score_report" required>
        </div>
        <div>
          <label>Punctuality (0–20)</label>
          <input class="input" type="number" min="0" max="20" name="score_punctuality" required>
        </div>
      </div>
      <div class="mt-2">
        <label>Remarks</label>
        <textarea class="input" name="remarks"></textarea>
      </div>
      <div class="mt-3"></div>
      <button class="btn" type="submit">Save</button>
    </form>
  </div>

  <div class="card">
    <h2>Recent Evaluations</h2>
    <table class="table">
      <tr>
        <th>Internship</th><th>Company</th>
        <th>Technical</th><th>Report</th>
        <th>Punctuality</th><th>Total</th>
        <th>Remarks</th><th>At</th>
      </tr>
      <?php if ($rows && $rows->num_rows): ?>
        <?php while($r=$rows->fetch_assoc()):
          $total = $r['score_technical'] + $r['score_report'] + $r['score_punctuality']; ?>
          <tr>
            <td>#<?php echo (int)$r['internship_id']; ?></td>
            <td><?php echo e($r['company']); ?></td>
            <td><?php echo (int)$r['score_technical']; ?></td>
            <td><?php echo (int)$r['score_report']; ?></td>
            <td><?php echo (int)$r['score_punctuality']; ?></td>
            <td><?php echo (int)$total; ?></td>
            <td><?php echo e($r['remarks']); ?></td>
            <td><?php echo e($r['evaluated_at']); ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="8">No evaluations yet.</td></tr>
      <?php endif; ?>
    </table>
  </div>
</div>
<div class="footer">Evaluations • Internship Management System</div>
</body>
</html>
