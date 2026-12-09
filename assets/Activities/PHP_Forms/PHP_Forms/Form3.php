<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form 3</title>
</head>
<body>

    <form method="POST" action="">
        <p>
            <label for="full_name">Full Name:</label><br>
            <input type="text" id="full_name" name="full_name">
        </p>
        <p>
            <label for="email">Email Address:</label><br>
            <input type="email" id="email" name="email">
        </p>
        <p>
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password">
        </p>
        <p>
            Gender:<br>
            <input type="radio" id="male" name="gender" value="Male">
            <label for="male">Male</label>
            <input type="radio" id="female" name="gender" value="Female">
            <label for="female">Female</label>
            <input type="radio" id="other" name="gender" value="Other">
            <label for="other">Other</label>
        </p>
        <p>
            <label for="course">Course:</label><br>
            <select id="course" name="course">
                <option value="BS Information Technology">BS Information Technology</option>
                <option value="BS Computer Science">BS Computer Science</option>
                <option value="BS Information Systems">BS Information Systems</option>
                <option value="BS Computer Engineering">BS Computer Engineering</option>
            </select>
        </p>
        <button type="submit">Submit</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $fullName = $_POST["full_name"] ?? "";
        $email    = $_POST["email"] ?? "";
        $gender   = $_POST["gender"] ?? "Not specified";
        $course   = $_POST["course"] ?? "";
        // Password is intentionally NOT displayed.

        echo "<h3>Registration Details</h3>";
        echo "<p>Full Name: " . htmlspecialchars($fullName) . "</p>";
        echo "<p>Email Address: " . htmlspecialchars($email) . "</p>";
        echo "<p>Gender: " . htmlspecialchars($gender) . "</p>";
        echo "<p>Course: " . htmlspecialchars($course) . "</p>";
    }
    ?>
</body>
</html>
