<?php
// status.php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.html");
  exit;
}
include 'db.php';
$uid = intval($_SESSION['user_id']);

$sql = "SELECT a.id, s.name AS service, a.appointment_time, a.status
        FROM appointments a
        LEFT JOIN services s ON a.service_id = s.id
        WHERE a.user_id = ?
        ORDER BY a.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $uid);
$stmt->execute();
$res = $stmt->get_result();
$appointments = $res->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>My Appointments | Barangay Ilaya</title>
  <link rel="stylesheet" href="assets/css/table.css">
  <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
  <div class="sidebar">
    <div class="brand">Barangay Ilaya</div>
    <ul>
      <li><a href="dashboard.php">Book Appointment</a></li>
      <li><a class="active" href="status.php">My Appointments</a></li>
      <li><a href="services.php">Services</a></li>
      <li><a href="account.php">Account</a></li>
      <li><a href="inbox.php">Inbox</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </div>

  <div class="main">
    <header>
      <h1>My Appointments</h1>
      <p>View, edit, or delete your appointments.</p>
    </header>

    <div class="table-card">
      <table>
        <thead>
          <tr>
            <th>Service</th>
            <th>Time</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($appointments) === 0): ?>
            <tr><td colspan="4">No appointments yet.</td></tr>
          <?php else: ?>
            <?php foreach ($appointments as $a): ?>
              <tr>
                <td><?= htmlspecialchars($a['service']) ?></td>
                <td><?= htmlspecialchars($a['appointment_time']) ?></td>
                <td><span class="badge <?= strtolower($a['status']) ?>"><?= htmlspecialchars($a['status']) ?></span></td>
                <td>
                  <?php if ($a['status'] !== 'Cancelled'): ?>
                    <a href="edit_appointment.php?id=<?= $a['id'] ?>" class="btn">Edit</a>
                    <a href="delete_appointment.php?id=<?= $a['id'] ?>" class="btn danger" onclick="return confirm('Delete this appointment?')">Delete</a>
                  <?php else: ?>
                    <em>Cancelled</em>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Admin quick block to approve (only visible to admin role) -->
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
      <section class="admin-actions">
        <h3>Admin Controls</h3>
        <p>Approve or cancel appointment requests:</p>
        <div class="admin-list">
          <?php
            $q2 = $conn->query("SELECT a.id, u.name as uname, s.name as sname, a.appointment_time, a.status
                               FROM appointments a
                               LEFT JOIN users u ON a.user_id = u.id
                               LEFT JOIN services s ON a.service_id = s.id
                               ORDER BY a.created_at DESC LIMIT 50");
            while ($row = $q2->fetch_assoc()):
          ?>
          <div class="admin-item">
            <div><strong><?= htmlspecialchars($row['uname']) ?></strong> — <?= htmlspecialchars($row['sname']) ?> (<?= $row['appointment_time'] ?>)</div>
            <div>
              <form action="approve_appointment.php" method="POST" style="display:inline">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <button name="action" value="approve" class="btn small">Approve</button>
                <button name="action" value="pending" class="btn small">Set Pending</button>
                <button name="action" value="cancel" class="btn small danger">Cancel</button>
              </form>
            </div>
          </div>
          <?php endwhile; ?>
        </div>
      </section>
    <?php endif; ?>

  </div>
</body>
</html>
