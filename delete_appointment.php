<?php
// delete_appointment.php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.html"); exit; }
$id = intval($_GET['id']);
$uid = intval($_SESSION['user_id']);

$stmt = $conn->prepare("SELECT user_id FROM appointments WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$r) { die("Appointment not found"); }
if ($r['user_id'] != $uid && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin')) { die("Not authorized"); }

$stmt = $conn->prepare("UPDATE appointments SET status = 'Cancelled' WHERE id = ?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
  $msg = "Your appointment #$id has been cancelled.";
  $ins = $conn->prepare("INSERT INTO inbox (user_id, message) VALUES (?, ?)");
  $ins->bind_param("is", $r['user_id'], $msg);
  $ins->execute();
  header("Location: status.php");
  exit;
}
?>
