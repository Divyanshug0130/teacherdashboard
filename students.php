<?php
session_start();
require_once __DIR__ . '/../config.php';
require_login();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare(
        'INSERT INTO students(name,email,department,batch) VALUES (?,?,?,?)'
    );
    $stmt->bind_param(
        'ssss',
        $_POST['name'],
        $_POST['email'],
        $_POST['department'],
        $_POST['batch']
    );
    $msg = $stmt->execute() ? 'Student added.' : 'Error adding student.';
}

$rows = $conn->query('SELECT * FROM students ORDER BY created_at DESC');
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Students • IMS</title>
<link rel="stylesheet" href="/teacher_dashboard/assets/style.css">
</head>
<body>
<?php include '_navbar.php'; ?>
<div class="page">
  <div class="card">
    <h2>Add Student</h2>
    <?php if ($msg): ?><div class="alert ok"><?php echo e($msg); ?></div><?php endif; ?>
    <form method="post">
      <div class="form-row">
        <div>
          <label>Name</label>
          <input class="input" name="name" required>
        </div>
        <div>
          <label>Email</label>
          <input class="input" type="email" name="email" required>
        </div>
      </div>
      <div class="form-row mt-2">
        <div>
          <label>Department</label>
          <input class="input" name="department">
        </div>
        <div>
          <label>Batch</label>
          <input class="input" name="batch" placeholder="2024-2025">
        </div>
      </div>
      <div class="mt-3"></div>
      <button class="btn" type="submit">Save</button>
    </form>
  </div>

  <div class="card">
    <h2>All Students</h2>
    <table class="table">
      <tr><th>ID</th><th>Name</th><th>Email</th><th>Department</th><th>Batch</th></tr>
      <?php if ($rows && $rows->num_rows): ?>
        <?php while($r = $rows->fetch_assoc()): ?>
          <tr>
            <td><?php echo (int)$r['id']; ?></td>
            <td><?php echo e($r['name']); ?></td>
            <td><?php echo e($r['email']); ?></td>
            <td><?php echo e($r['department']); ?></td>
            <td><?php echo e($r['batch']); ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5">No students yet.</td></tr>
      <?php endif; ?>
    </table>
  </div>
</div>
<div class="footer">Students • Internship Management System</div>
</body>
</html>
