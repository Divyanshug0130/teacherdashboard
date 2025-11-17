<?php
session_start();
require_once __DIR__ . '/../config.php';
require_login();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare(
      'INSERT INTO progress_reports(internship_id,week_no,report_text)
       VALUES (?,?,?)'
    );
    $stmt->bind_param('iis',
        $_POST['internship_id'],
        $_POST['week_no'],
        $_POST['report_text']
    );
    $msg = $stmt->execute() ? 'Progress report added.' : 'Error saving progress.';
}

$rows = $conn->query(
  'SELECT p.*, i.company, i.title
     FROM progress_reports p
     JOIN internships i ON i.id=p.internship_id
    ORDER BY p.created_at DESC'
);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Progress • IMS</title>
<link rel="stylesheet" href="/teacher_dashboard/assets/style.css">
</head>
<body>
<?php include '_navbar.php'; ?>
<div class="page">
  <div class="card">
    <h2>Add Progress Report</h2>
    <?php if ($msg): ?><div class="alert ok"><?php echo e($msg); ?></div><?php endif; ?>
    <form method="post">
      <div class="form-row">
        <div>
          <label>Internship ID</label>
          <input class="input" type="number" name="internship_id" required>
        </div>
        <div>
          <label>Week No.</label>
          <input class="input" type="number" name="week_no" required>
        </div>
      </div>
      <div class="mt-2">
        <label>Report</label>
        <textarea class="input" name="report_text" required></textarea>
      </div>
      <div class="mt-3"></div>
      <button class="btn" type="submit">Save</button>
    </form>
  </div>

  <div class="card">
    <h2>Progress Reports</h2>
    <table class="table">
      <tr><th>Internship</th><th>Company</th><th>Week</th><th>Report</th><th>At</th></tr>
      <?php if($rows && $rows->num_rows): ?>
        <?php while($r=$rows->fetch_assoc()): ?>
          <tr>
            <td>#<?php echo (int)$r['internship_id']; ?></td>
            <td><?php echo e($r['company']); ?></td>
            <td><?php echo (int)$r['week_no']; ?></td>
            <td><?php echo e($r['report_text']); ?></td>
            <td><?php echo e($r['created_at']); ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5">No progress reports yet.</td></tr>
      <?php endif; ?>
    </table>
  </div>
</div>
<div class="footer">Progress • Internship Management System</div>
</body>
</html>
