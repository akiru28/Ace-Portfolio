<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form 4</title>
</head>
<body>

    <form method="POST" action="">
        <p>
            <label for="student_name">Student Name:</label><br>
            <input type="text" id="student_name" name="student_name">
        </p>
        <p>
            <label for="subject">Subject:</label><br>
            <select id="subject" name="subject">
                <option value="PHP Programming">PHP Programming</option>
                <option value="Web Systems and Technologies">Web Systems and Technologies</option>
                <option value="Information Security">Information Security</option>
                <option value="Quantitative Methods">Quantitative Methods</option>
            </select>
        </p>
        <p>
            <label for="feedback">Feedback:</label><br>
            <textarea id="feedback" name="feedback" rows="5" cols="40"></textarea>
        </p>
        <button type="submit">Submit Feedback</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $name     = $_POST["student_name"] ?? "";
        $subject  = $_POST["subject"] ?? "";
        $feedback = $_POST["feedback"] ?? "";

        echo "<h3>Feedback Submitted Successfully!</h3>";
        echo "<p>Student Name: " . htmlspecialchars($name) . "</p>";
        echo "<p>Subject: " . htmlspecialchars($subject) . "</p>";
        echo "<p>Feedback: " . nl2br(htmlspecialchars($feedback)) . "</p>";
    }
    ?>
</body>
</html>
