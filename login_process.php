<?php
// login_process.php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $password = $_POST['password'];

  $stmt = $conn->prepare("SELECT id, password, name, role FROM users WHERE username = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $res = $stmt->get_result();
  if ($row = $res->fetch_assoc()) {
    if (password_verify($password, $row['password'])) {
      $_SESSION['user_id'] = $row['id'];
      $_SESSION['username'] = $username;
      $_SESSION['name'] = $row['name'];
      $_SESSION['role'] = $row['role'];
      header("Location: dashboard.php");
      exit;
    } else {
      die("Invalid credentials. <a href='login.html'>Back</a>");
    }
  } else {
    die("User not found. <a href='signup.html'>Create account</a>");
  }
}
?>
