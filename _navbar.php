<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<link rel="stylesheet" href="/teacher_dashboard/assets/style.css">
<div class="navbar">
  <a href="dashboard.php"><b>Dashboard</b></a>
  <a href="students.php">Students</a>
  <a href="internships.php">Internships</a>
  <a href="evaluations.php">Evaluations</a>
  <a href="guidelines.php">Guidelines</a>
  <a href="progress.php">Progress</a>
  <span class="spacer"></span>
  <div class="user">
  <?php if(isset($_SESSION['teacher_name'])): ?>
    <?php echo e($_SESSION['teacher_name']); ?>
    <?php if(isset($_SESSION['teacher_emp'])): ?>
      (<?php echo e($_SESSION['teacher_emp']); ?>)
    <?php endif; ?>
  <?php endif; ?>
</div>

  <a href="logout.php">Logout</a>
</div>
