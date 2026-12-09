<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form 2</title>
</head>
<body>

    <form method="GET" action="">
        <label for="keyword">Search Keyword:</label>
        <input type="text" id="keyword" name="keyword">
        <button type="submit">Search</button>
    </form>

    <?php
    if (isset($_GET["keyword"])) {
        echo "<p>You searched for: " . htmlspecialchars($_GET["keyword"]) . "</p>";
    }
    ?>
</body>
</html>
