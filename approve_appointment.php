<?php
// approve_appointment.php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { die("Admin only"); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = intval($_POST['id']);
  $action = $_POST['action']; // approve/pending/cancel
  $newStatus = $action === 'approve' ? 'Approved' : ($action === 'cancel' ? 'Cancelled' : 'Pending');

  $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ?");
  $stmt->bind_param("si", $newStatus, $id);
  if ($stmt->execute()) {
    // notify user
    $stmt = $conn->prepare("SELECT user_id, appointment_time FROM appointments WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $ap = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($ap) {
      $msg = "Your appointment #{$id} ({$ap['appointment_time']}) status is now {$newStatus}.";
      $ins = $conn->prepare("INSERT INTO inbox (user_id, message) VALUES (?, ?)");
      $ins->bind_param("is", $ap['user_id'], $msg);
      $ins->execute();
    }
    header("Location: status.php");
    exit;
  }
}
?>
