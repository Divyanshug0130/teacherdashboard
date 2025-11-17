<?php
session_start();
require_once __DIR__ . '/../config.php';
require_login();

$msg = '';
$uploadDirFs = __DIR__ . '/../uploads';
@mkdir($uploadDirFs,0777,true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $title = $_POST['title'] ?? 'Guidelines';
    if (is_uploaded_file($_FILES['file']['tmp_name'])) {
        $safeName = preg_replace('/[^a-zA-Z0-9._-]/','_', $_FILES['file']['name']);
        $fname    = time() . '_' . $safeName;
        $targetFs = $uploadDirFs . '/' . $fname;
        $targetWeb= '../uploads/' . $fname;
        if (move_uploaded_file($_FILES['file']['tmp_name'], $targetFs)) {
            $stmt = $conn->prepare('INSERT INTO guidelines(title,file_path) VALUES (?,?)');
            $stmt->bind_param('ss', $title, $targetWeb);
            $msg = $stmt->execute() ? 'File uploaded.' : 'DB error saving file info.';
        } else {
            $msg = 'Upload failed.';
        }
    } else {
        $msg = 'No file selected.';
    }
}

$rows = $conn->query('SELECT * FROM guidelines ORDER BY uploaded_at DESC');
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Guidelines • IMS</title>
<link rel="stylesheet" href="/teacher_dashboard/assets/style.css">
</head>
<body>
<?php include '_navbar.php'; ?>
<div class="page">
  <div class="card">
    <h2>Upload Guidelines</h2>
    <?php if ($msg): ?><div class="alert ok"><?php echo e($msg); ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data">
      <div class="form-row">
        <div>
          <label>Title</label>
          <input class="input" name="title" required>
        </div>
        <div>
          <label>File</label>
          <input class="input" type="file" name="file" required>
        </div>
      </div>
      <div class="mt-3"></div>
      <button class="btn" type="submit">Upload</button>
    </form>
  </div>

  <div class="card">
    <h2>Guidelines Files</h2>
    <table class="table">
      <tr><th>Title</th><th>File</th><th>Uploaded At</th></tr>
      <?php if ($rows && $rows->num_rows): ?>
        <?php while($r=$rows->fetch_assoc()): ?>
          <tr>
            <td><?php echo e($r['title']); ?></td>
            <td><a class="btn secondary" href="<?php echo e($r['file_path']); ?>" target="_blank">Open</a></td>
            <td><?php echo e($r['uploaded_at']); ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="3">No files yet.</td></tr>
      <?php endif; ?>
    </table>
  </div>
</div>
<div class="footer">Guidelines • Internship Management System</div>
</body>
</html>
