<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form 1</title>
</head>
<body>

    <form method="POST" action="">
        <label for="student_name">Enter your name:</label>
        <input type="text" id="student_name" name="student_name">
        <button type="submit">Submit</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $name = $_POST["student_name"] ?? "";
        echo "<p>Hello, " . htmlspecialchars($name) . "!</p>";
    }
    ?>
</body>
</html>
