<?php
session_start();
require_once __DIR__ . '/../config.php';
require_login();

$students = $conn->query('SELECT COUNT(*) c FROM students')->fetch_assoc()['c'] ?? 0;
$interns  = $conn->query('SELECT COUNT(*) c FROM internships')->fetch_assoc()['c'] ?? 0;
$pending  = $conn->query("SELECT COUNT(*) c FROM internships WHERE status='pending'")
                  ->fetch_assoc()['c'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Dashboard • IMS</title>
<link rel="stylesheet" href="/teacher_dashboard/assets/style.css">
</head>
<body>
<?php include '_navbar.php'; ?>
<div class="page">
  <div class="card">
    <h1>Dashboard</h1>
    <p>Welcome, <?php echo e($_SESSION['teacher_name']); ?>.</p>
  </div>

  <div class="card">
    <div class="form-row">
      <div class="card">
        <h3>Total Students</h3>
        <p style="font-size:26px;font-weight:bold;"><?php echo $students; ?></p>
      </div>
      <div class="card">
        <h3>Total Internships</h3>
        <p style="font-size:26px;font-weight:bold;"><?php echo $interns; ?></p>
      </div>
    </div>
    <div class="mt-2"></div>
    <div class="card">
      <h3>Pending Applications</h3>
      <p style="font-size:26px;font-weight:bold;"><?php echo $pending; ?></p>
    </div>
  </div>
</div>
<div class="footer">Internship Management System • Dashboard</div>
</body>
</html>
