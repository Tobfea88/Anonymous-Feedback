<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $message = $_POST["feedback"] ?? "";

    if (!empty($message)) {
        $conn = new mysqli("localhost", "root", "", "feedback_system");

        if ($conn->connect_error) {
            header("Location: index2.php?status=error");
            exit();
        }

        $stmt = $conn->prepare("INSERT INTO feedback (message) VALUES (?)");
        $stmt->bind_param("s", $message);

        if ($stmt->execute()) {
            header("Location: index2.php?status=success");
        } else {
            header("Location: index2.php?status=error");
        }

        $stmt->close();
        $conn->close();
    } else {
        header("Location: index2.php?status=empty");
    }
    exit();
}
?>