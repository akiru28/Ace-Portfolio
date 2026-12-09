<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form 6</title>
</head>
<body>

    <form method="POST" action="">
        <label for="full_name">Full Name:</label>
        <input type="text" id="full_name" name="full_name">
        <button type="submit">Submit</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $name = trim($_POST["full_name"] ?? "");

        if ($name === "") {
            echo "<p>Please enter your name.</p>";
        } else {
            echo "<p>Welcome, " . htmlspecialchars($name) . "!</p>";
        }
    }
    ?>
</body>
</html>
