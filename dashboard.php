<?php
// dashboard.php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.html");
  exit;
}
include 'db.php';

// Load services
$srvRes = $conn->query("SELECT * FROM services ORDER BY id ASC");
$services = $srvRes->fetch_all(MYSQLI_ASSOC);

// get taken times for quick lookup
$taken = [];
$q = $conn->query("SELECT appointment_time FROM appointments WHERE status <> 'Cancelled'");
while ($r = $q->fetch_assoc()) {
  $taken[$r['appointment_time']] = true;
}

// optionally preselect service
$preService = isset($_GET['service_id']) ? intval($_GET['service_id']) : '';
?>
<!DOCTYPE html>
<?php
// dashboard.php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.html");
  exit;
}
include 'db.php';

// Load services
$srvRes = $conn->query("SELECT * FROM services ORDER BY id ASC");
$services = $srvRes->fetch_all(MYSQLI_ASSOC);

// get taken times for quick lookup
$taken = [];
$q = $conn->query("SELECT appointment_time FROM appointments WHERE status <> 'Cancelled'");
while ($r = $q->fetch_assoc()) {
  $taken[$r['appointment_time']] = true;
}

// optionally preselect service
$preService = isset($_GET['service_id']) ? intval($_GET['service_id']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dashboard | Barangay Ilaya</title>
  <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
  <div class="sidebar">
    <div class="brand">Barangay Ilaya</div>
    <ul>
      <li><a class="active" href="dashboard.php">Book Appointment</a></li>
      <li><a href="status.php">My Appointments</a></li>
      <li><a href="services.php">Services</a></li>
      <li><a href="account.php">Account</a></li>
      <li><a href="inbox.php">Inbox</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </div>

  <div class="main">
    <header>
      <h1>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h1>
      <p>Select service and choose time below (10-minute intervals, 08:00–17:00).</p>
    </header>

    <section class="booking-section">
      <form action="appointment_process.php" method="POST" class="booking-card">
        <label>Service</label>
        <select name="service_id" required>
          <option value="">-- Select Service --</option>
          <?php foreach ($services as $s): ?>
            <option value="<?= $s['id'] ?>" <?= ($preService && $preService==$s['id']) ? 'selected': '' ?>>
              <?= htmlspecialchars($s['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <label>Available Time</label>
        <div class="slots-grid">
          <?php
            $start = strtotime("08:00");
            $end = strtotime("17:00");
            while ($start < $end) {
              $next = $start + 600; // 10 minutes
              $slot = date("H:i", $start) . " - " . date("H:i", $next);
              $label = date("h:i A", $start) . " - " . date("h:i A", $next);
              $isTaken = isset($taken[$slot]);
              ?>
              <label class="slot <?= $isTaken ? 'taken' : '' ?>">
                <input type="radio" name="appointment_time" value="<?= $slot ?>" <?= $isTaken ? 'disabled' : '' ?> />
                <span class="slot-label">
                  <?= $label ?>
                  <?php if ($isTaken): ?><small>• Taken</small><?php endif; ?>
                </span>
              </label>
          <?php
              $start = $next;
            }
          ?>
        </div>

        <button type="submit" class="btn-primary">Submit Appointment</button>
      </form>

      <aside class="help-card">
        <h3>How it works</h3>
        <ol>
          <li>Choose a service from the dropdown.</li>
          <li>Pick an available 10-minute time slot.</li>
          <li>Submit — your appointment status will be <strong>Pending</strong> until approved.</li>
        </ol>
        <p>Note: Bookings that are already taken are disabled.</p>
      </aside>
    </section>
  </div>
</body>
</html>
