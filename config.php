<?php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';               // default for WAMP
$DB_NAME = 'internship_db';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function is_logged_in() {
    return isset($_SESSION['teacher_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function login_by_empid($conn, $emp_id, $password) {
    $stmt = $conn->prepare(
        'SELECT id, emp_id, name, email, password_hash 
         FROM teachers WHERE emp_id = ?'
    );
    $stmt->bind_param('s', $emp_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $hash = strtoupper(hash('sha256', $password));
        if (hash_equals($row['password_hash'], $hash)) {
            $_SESSION['teacher_id']    = $row['id'];
            $_SESSION['teacher_emp']   = $row['emp_id'];
            $_SESSION['teacher_name']  = $row['name'];
            $_SESSION['teacher_email'] = $row['email'];
            return true;
        }
    }
    return false;
}
