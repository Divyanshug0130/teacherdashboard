<?php
session_start();
require_once __DIR__ . '/../config.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emp_id   = $_POST['emp_id']   ?? '';
    $password = $_POST['password'] ?? '';
    if (login_by_empid($conn, $emp_id, $password)) {
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid Employee ID or password';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Teacher Login</title>
<link rel="stylesheet" href="/teacher_dashboard/assets/style.css">
</head>
<body>
<div class="login-wrap">
  <div class="card login-card">
    <h2>Teacher Login</h2>
    <?php if ($error): ?>
      <div class="alert error"><?php echo e($error); ?></div>
    <?php endif; ?>
    <form method="post">
      <label>Employee ID</label>
      <input class="input" name="emp_id" required placeholder="T001">
      <div class="mt-2"></div>
      <label>Password</label>
      <input class="input" type="password" name="password" required placeholder="••••••••">
      <div class="mt-3"></div>
      <button class="btn" type="submit">Login</button>
      <p class="mt-2" style="font-size:12px;color:#6b7280;">
        Demo → ID: <b>T001</b>, Password: <b>teacher123</b>
      </p>
    </form>
  </div>
</div>
<div class="footer">Internship Management System • Teacher Panel</div>
</body>
</html>
