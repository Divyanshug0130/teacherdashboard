<?php
session_start();
require_once __DIR__ . '/../config.php';
require_login();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])) {
    $stmt = $conn->prepare(
        'INSERT INTO internships(student_id,company,title,start_date,end_date,status,notes)
         VALUES (?,?,?,?,?,"pending",?)'
    );
    $stmt->bind_param(
        'isssss',
        $_POST['student_id'],
        $_POST['company'],
        $_POST['title'],
        $_POST['start_date'],
        $_POST['end_date'],
        $_POST['notes']
    );
    $msg = $stmt->execute() ? 'Internship application created.' : 'Error creating application.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['set_status'])) {
    $stmt = $conn->prepare('UPDATE internships SET status=? WHERE id=?');
    $stmt->bind_param('si', $_POST['status'], $_POST['id']);
    $stmt->execute();
}

$rows = $conn->query(
    'SELECT i.*, s.name AS student_name
       FROM internships i
       JOIN students s ON s.id=i.student_id
      ORDER BY i.created_at DESC'
);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Internships • IMS</title>
<link rel="stylesheet" href="/teacher_dashboard/assets/style.css">
</head>
<body>
<?php include '_navbar.php'; ?>
<div class="page">
  <div class="card">
    <h2>Create Internship (Demo)</h2>
    <?php if ($msg): ?><div class="alert ok"><?php echo e($msg); ?></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="create" value="1">
      <div class="form-row">
        <div>
          <label>Student ID</label>
          <input class="input" type="number" name="student_id" required>
        </div>
        <div>
          <label>Company</label>
          <input class="input" name="company" required>
        </div>
      </div>
      <div class="form-row mt-2">
        <div>
          <label>Title</label>
          <input class="input" name="title" required>
        </div>
        <div>
          <label>Start Date</label>
          <input class="input" type="date" name="start_date">
        </div>
      </div>
      <div class="form-row mt-2">
        <div>
          <label>End Date</label>
          <input class="input" type="date" name="end_date">
        </div>
        <div>
          <label>Notes</label>
          <input class="input" name="notes">
        </div>
      </div>
      <div class="mt-3"></div>
      <button class="btn" type="submit">Save</button>
    </form>
  </div>

  <div class="card">
    <h2>Internship Applications</h2>
    <table class="table">
      <tr>
        <th>ID</th><th>Student</th><th>Company</th><th>Title</th>
        <th>Duration</th><th>Status</th><th>Action</th>
      </tr>
      <?php if ($rows && $rows->num_rows): ?>
        <?php while($r = $rows->fetch_assoc()): ?>
          <tr>
            <td><?php echo (int)$r['id']; ?></td>
            <td><?php echo e($r['student_name']); ?></td>
            <td><?php echo e($r['company']); ?></td>
            <td><?php echo e($r['title']); ?></td>
            <td><?php echo e($r['start_date']); ?> → <?php echo e($r['end_date']); ?></td>
            <td><span class="badge <?php echo e($r['status']); ?>"><?php echo ucfirst($r['status']); ?></span></td>
            <td>
              <form method="post" style="display:inline;">
                <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                <input type="hidden" name="set_status" value="1">
                <button class="btn success" name="status" value="approved">Approve</button>
                <button class="btn danger" name="status" value="rejected">Reject</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="7">No internships yet.</td></tr>
      <?php endif; ?>
    </table>
  </div>
</div>
<div class="footer">Internships • Internship Management System</div>
</body>
</html>
