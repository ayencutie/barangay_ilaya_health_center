<?php
// appointment_process.php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) {
  header("Location: login.html");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user_id = intval($_SESSION['user_id']);
  $service_id = intval($_POST['service_id']);
  $appointment_time = trim($_POST['appointment_time']);

  if (!$service_id || !$appointment_time) {
    die("Missing fields. <a href='dashboard.php'>Back</a>");
  }

  // check if slot already taken (status not Cancelled)
  $stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM appointments WHERE appointment_time = ? AND status <> 'Cancelled'");
  $stmt->bind_param("s", $appointment_time);
  $stmt->execute();
  $res = $stmt->get_result()->fetch_assoc();
  if ($res['cnt'] > 0) {
    echo "<script>alert('Slot already taken. Please choose another time.'); window.location='dashboard.php';</script>";
    exit;
  }
  $stmt->close();

  // insert appointment
  $stmt = $conn->prepare("INSERT INTO appointments (user_id, service_id, appointment_time) VALUES (?, ?, ?)");
  $stmt->bind_param("iis", $user_id, $service_id, $appointment_time);
  if ($stmt->execute()) {
    // add inbox notification
    $msg = "You requested an appointment ($appointment_time). Status: Pending.";
    $ins = $conn->prepare("INSERT INTO inbox (user_id, message) VALUES (?, ?)");
    $ins->bind_param("is", $user_id, $msg);
    $ins->execute();
    echo "<script>alert('Appointment requested successfully.'); window.location='status.php';</script>";
    exit;
  } else {
    echo "Error: " . $conn->error;
  }
}
?>
