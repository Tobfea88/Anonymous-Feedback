<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit();
}

$conn = new mysqli("localhost", "root", "", "feedback_system");
$feedbacks = [];

if (!$conn->connect_error) {
    $result = $conn->query("SELECT message, submitted_at FROM feedback ORDER BY submitted_at DESC");
    while ($row = $result->fetch_assoc()) {
        $feedbacks[] = $row;
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Page</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<body>
  <div class="admin-container">
    <h2>Welcome, Admin <a href="logout.php">Logout</a></h2>
    <h3>Feedbacks Received</h3>

    <?php if (empty($feedbacks)): ?>
      <p>No feedback yet.</p>
    <?php else: ?>
      <div class="feedback-list">
        <?php foreach ($feedbacks as $fb): ?>
          <div class="feedback-card">
            <p class="message"><?= nl2br(htmlspecialchars($fb['message'])) ?></p>
            <p class="timestamp">Submitted: <?= htmlspecialchars($fb['submitted_at']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>