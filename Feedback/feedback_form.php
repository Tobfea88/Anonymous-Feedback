<?php
$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $feedback = $_POST["feedback"] ?? "";

    if (!empty($feedback)) {
        $conn = new mysqli("localhost", "root", "", "feedback_system");

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $stmt = $conn->prepare("INSERT INTO feedback (message) VALUES (?)");
        $stmt->bind_param("s", $feedback);
        $stmt->execute();

        $stmt->close();
        $conn->close();

        $message = "Feedback submitted successfully!";
        $success = true;
    } else {
        $message = "Feedback is empty!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Feedback Form</title>
  <style>
    .message {
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 5px;
    }
    .success { background-color: #d4edda; color: #155724; }
    .error { background-color: #f8d7da; color: #721c24; }
  </style>
</head>
<body>
  <h2>Submit Feedback</h2>

  <?php if (!empty($message)): ?>
    <div class="message <?php echo $success ? 'success' : 'error'; ?>">
      <?php echo htmlspecialchars($message); ?>
    </div>
  <?php endif; ?>

  <form method="POST" action="">
    <textarea name="feedback" rows="5" cols="50" placeholder="Enter your feedback here..." required></textarea><br><br>
    <button type="submit">Send Feedback</button>
  </form>
</body>
</html>
