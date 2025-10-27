<?php
// signup_process.php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $contact = trim($_POST['contact']);
  $username = trim($_POST['username']);
  $password = $_POST['password'];

  if (!$username || !$password || !$name) {
    die("Required fields missing.");
  }

  // check username exists
  $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $stmt->store_result();
  if ($stmt->num_rows > 0) {
    $stmt->close();
    die("Username already taken. <a href='signup.html'>Back</a>");
  }
  $stmt->close();

  $hash = password_hash($password, PASSWORD_DEFAULT);
  $stmt = $conn->prepare("INSERT INTO users (username, password, name, email, contact) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("sssss", $username, $hash, $name, $email, $contact);
  if ($stmt->execute()) {
    // auto-login
    $_SESSION['user_id'] = $stmt->insert_id;
    $_SESSION['username'] = $username;
    $_SESSION['name'] = $name;
    header("Location: dashboard.php");
    exit;
  } else {
    echo "Error: " . $conn->error;
  }
}
?>
