<?php
// edit_appointment.php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.html"); exit; }
$uid = intval($_SESSION['user_id']);

if (!isset($_GET['id'])) { header("Location: status.php"); exit; }
$id = intval($_GET['id']);

// ensure appointment belongs to user (unless admin)
$stmt = $conn->prepare("SELECT * FROM appointments WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$appt = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$appt) { die("Appointment not found"); }
if ($appt['user_id'] != $uid && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin')) {
  die("Not authorized");
}

// handle POST update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $newSlot = trim($_POST['appointment_time']);
  // check taken by others
  $stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM appointments WHERE appointment_time = ? AND id <> ? AND status <> 'Cancelled'");
  $stmt->bind_param("si", $newSlot, $id);
  $stmt->execute();
  $cnt = $stmt->get_result()->fetch_assoc()['cnt'];
  $stmt->close();
  if ($cnt > 0) {
    echo "<script>alert('Target slot already taken.'); window.location='edit_appointment.php?id={$id}';</script>";
    exit;
  }
  $stmt = $conn->prepare("UPDATE appointments SET appointment_time = ?, status = 'Pending' WHERE id = ?");
  $stmt->bind_param("si", $newSlot, $id);
  if ($stmt->execute()) {
    $msg = "Your appointment #{$id} was moved to {$newSlot}. Status: Pending.";
    $ins = $conn->prepare("INSERT INTO inbox (user_id, message) VALUES (?, ?)");
    $ins->bind_param("is", $appt['user_id'], $msg);
    $ins->execute();
    echo "<script>alert('Appointment updated'); window.location='status.php';</script>";
    exit;
  }
}

// compute slots and taken
$taken = [];
$q = $conn->query("SELECT appointment_time FROM appointments WHERE status <> 'Cancelled' AND id <> $id");
while ($r = $q->fetch_assoc()) $taken[$r['appointment_time']] = true;
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Edit Appointment</title>
  <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
  <div class="sidebar">
    <div class="brand">Barangay Ilaya</div>
    <ul>
      <li><a href="dashboard.php">Book Appointment</a></li>
      <li><a href="status.php" class="active">My Appointments</a></li>
      <li><a href="services.php">Services</a></li>
    </ul>
  </div>
  <div class="main">
    <header><h1>Edit Appointment #<?= $id ?></h1></header>
    <form method="POST" class="booking-card">
      <label>Choose new time</label>
      <div class="slots-grid">
        <?php
          $start = strtotime("08:00"); $end = strtotime("17:00");
          while ($start < $end) {
            $next = $start + 600;
            $slot = date("H:i", $start) . " - " . date("H:i", $next);
            $label = date("h:i A", $start) . " - " . date("h:i A", $next);
            $isTaken = isset($taken[$slot]);
            $checked = ($appt['appointment_time'] === $slot) ? 'checked' : '';
            ?>
            <label class="slot <?= $isTaken ? 'taken' : '' ?>">
              <input type="radio" name="appointment_time" value="<?= $slot ?>" <?= $isTaken ? 'disabled' : '' ?> <?= $checked ?>>
              <span class="slot-label"><?= $label ?> <?= $isTaken ? '<small>• Taken</small>' : '' ?></span>
            </label>
        <?php $start = $next; } ?>
      </div>

      <button class="btn-primary" type="submit">Save</button>
      <a class="btn" href="status.php">Cancel</a>
    </form>
  </div>
</body>
</html>
