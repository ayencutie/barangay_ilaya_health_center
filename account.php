<?php
// account.php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.html"); exit; }
include 'db.php';
$uid = intval($_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $contact = trim($_POST['contact']);
    $email = trim($_POST['email']);
    $stmt = $conn->prepare("UPDATE users SET name = ?, contact = ?, email = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $contact, $email, $uid);
    $stmt->execute();
    $_SESSION['name'] = $name;
    $msg = "Profile updated.";
  } elseif (isset($_POST['change_pass'])) {
    $old = $_POST['old_password']; $new = $_POST['new_password'];
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $hash = $stmt->get_result()->fetch_assoc()['password'];
    if (password_verify($old, $hash)) {
      $newhash = password_hash($new, PASSWORD_DEFAULT);
      $u = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
      $u->bind_param("si", $newhash, $uid);
      $u->execute();
      $msg = "Password changed.";
    } else {
      $err = "Old password incorrect.";
    }
  }
}

// load profile
$stmt = $conn->prepare("SELECT username, name, email, contact FROM users WHERE id = ?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Account | Barangay Ilaya</title>
  <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
  <div class="sidebar">
    <div class="brand">Barangay Ilaya</div>
    <ul>
      <li><a href="dashboard.php">Book Appointment</a></li>
      <li><a href="status.php">My Appointments</a></li>
      <li><a href="services.php">Services</a></li>
      <li><a class="active" href="account.php">Account</a></li>
      <li><a href="inbox.php">Inbox</a></li>
    </ul>
  </div>

  <div class="main">
    <header><h1>Account</h1></header>

    <div class="card">
      <?php if (!empty($msg)): ?><div class="notice"><?= $msg ?></div><?php endif; ?>
      <?php if (!empty($err)): ?><div class="error"><?= $err ?></div><?php endif; ?>

      <form method="POST">
        <label>Username (read-only)</label>
        <input type="text" value="<?= htmlspecialchars($profile['username']) ?>" disabled>

        <label>Full name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($profile['name']) ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($profile['email']) ?>">

        <label>Contact</label>
        <input type="text" name="contact" value="<?= htmlspecialchars($profile['contact']) ?>">

        <button class="btn" name="update_profile">Save profile</button>
      </form>

      <hr>

      <form method="POST">
        <label>Old password</label>
        <input type="password" name="old_password" required>
        <label>New password</label>
        <input type="password" name="new_password" required>
        <button class="btn" name="change_pass">Change password</button>
      </form>
    </div>
  </div>
</body>
</html>
