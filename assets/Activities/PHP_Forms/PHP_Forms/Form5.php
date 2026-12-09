<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form 5</title>
</head>
<body>

    <form method="POST" action="">
        <p>Select your programming interests:</p>
        <input type="checkbox" id="php" name="interests[]" value="PHP">
        <label for="php">PHP</label><br>
        <input type="checkbox" id="java" name="interests[]" value="Java">
        <label for="java">Java</label><br>
        <input type="checkbox" id="python" name="interests[]" value="Python">
        <label for="python">Python</label><br>
        <input type="checkbox" id="javascript" name="interests[]" value="JavaScript">
        <label for="javascript">JavaScript</label><br><br>
        <button type="submit">Submit</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (!empty($_POST["interests"])) {
            echo "<h3>Your Selected Programming Interests:</h3>";
            foreach ($_POST["interests"] as $interest) {
                echo htmlspecialchars($interest) . "<br>";
            }
        } else {
            echo "<p>No programming interests selected.</p>";
        }
    }
    ?>
</body>
</html>
