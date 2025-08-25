
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Submit Anonymous Feedback</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="index2.0.css" />
  <style>
    .message {
      padding: 10px;
      border-radius: 5px;
      margin: 10px 0;
    }
    .success {
      background-color: #d4edda;
      color:rgb(38, 165, 68);
    }
    .error {
      background-color: #f8d7da;
      color:rgb(247, 2, 27);
    }
  </style>
</head>
<body>
  <nav>
    <div class="logo">FeedbackApp</div>
    <ul>
      <li><a href="index.html">Home</a></li>
      <li><a href="index2.php">Submit Feedback</a></li>
    </ul>
  </nav>

  <main class="submit-container">
    <h2>Submit Your Feedbacks</h2>
   
    <?php if (isset($_GET['status'])): ?>
  <?php if ($_GET['status'] === 'success'): ?>
    <p style="color: green;">Feedback submitted successfully!</p>
  <?php elseif ($_GET['status'] === 'error'): ?>
    <p style="color: red;">There was an error submitting your feedback.</p>
  <?php elseif ($_GET['status'] === 'empty'): ?>
    <p style="color: red;">Feedback cannot be empty!</p>
  <?php endif; ?>
<?php endif; ?>

    <form action="submit_feedback.php" method="POST">
      <textarea name="feedback" rows="6" cols="60" placeholder="Enter your feedback here..."></textarea><br><br>
      <button type="submit" class="btn-primary">Submit</button>
    </form>
  </main>
</body>
</html>
