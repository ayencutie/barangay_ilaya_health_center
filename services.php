<?php
// services.php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.html");
  exit;
}
include 'db.php';
$res = $conn->query("SELECT * FROM services ORDER BY id ASC");
$services = $res->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Services | Barangay Ilaya</title>
  <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
  <div class="sidebar">
    <div class="brand">Barangay Ilaya</div>
    <ul>
      <li><a href="dashboard.php">Book Appointment</a></li>
      <li><a href="status.php">My Appointments</a></li>
      <li><a class="active" href="services.php">Services</a></li>
      <li><a href="account.php">Account</a></li>
      <li><a href="inbox.php">Inbox</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </div>

  <div class="main">
    <header>
      <h1>Services</h1>
      <p>Available services at Barangay Ilaya Health Center</p>
    </header>

    <section class="services-grid">
      <?php foreach ($services as $s): ?>
        <article class="service-card">
          <div class="service-icon">🏥</div>
          <h3><?= htmlspecialchars($s['name']) ?></h3>
          <p><?= nl2br(htmlspecialchars($s['description'])) ?></p>
          <a href="dashboard.php?service_id=<?= $s['id'] ?>" class="btn">Book Now</a>
        </article>
      <?php endforeach; ?>
    </section>
  </div>
</body>
</html>
