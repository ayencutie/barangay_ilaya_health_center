<?php
// inbox.php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.html"); exit; }
include 'db.php';
$uid = intval($_SESSION['user_id']);

$stmt = $conn->prepare("SELECT * FROM inbox WHERE user_id = ? ORDER BY date_sent DESC LIMIT 100");
$stmt->bind_param("i", $uid);
$stmt->execute();
$res = $stmt->get_result();
$messages = $res->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Inbox</title>
  <link rel="stylesheet" href="assets/css/dashboard.css">
  <link rel="stylesheet" href="assets/css/table.css">
</head>
<body>
  <div class="sidebar">
    <div class="brand">Barangay Ilaya</div>
    <ul>
      <li><a href="dashboard.php">Book Appointment</a></li>
      <li><a href="status.php">My Appointments</a></li>
      <li><a href="services.php">Services</a></li>
      <li><a href="account.php">Account</a></li>
      <li><a class="active" href="inbox.php">Inbox</a></li>
    </ul>
  </div>

  <div class="main">
    <header><h1>Inbox</h1><p>Notifications and reminders</p></header>
    <div class="table-card">
      <?php if (count($messages) === 0): ?>
        <div>No messages.</div>
      <?php else: foreach ($messages as $m): ?>
        <div class="message">
          <div class="msg-date"><?= htmlspecialchars($m['date_sent']) ?></div>
          <div class="msg-body"><?= nl2br(htmlspecialchars($m['message'])) ?></div>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</body>
</html>
