<?php
$firstName = "Liam";
$lastName = "Mokoena";
$studentNumber = "ST10458239";
$cookieCreatedAt = date("Y-m-d H:i:s");

setcookie("first_name", $firstName, time() + 86400, "/");
setcookie("last_name", $lastName, time() + 86400, "/");
setcookie("student_number", $studentNumber, time() + 86400, "/");
setcookie("cookie_created_at", $cookieCreatedAt, time() + 86400, "/");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Created Cookies</title>
</head>
<body>
    <h1>Created Cookies</h1>

    <?php
    echo "<p>First name: " . htmlspecialchars($firstName) . "</p>";
    echo "<p>Last name: " . htmlspecialchars($lastName) . "</p>";
    echo "<p>Student number: " . htmlspecialchars($studentNumber) . "</p>";
    echo "<p>Time the cookie was created: " . htmlspecialchars($cookieCreatedAt) . "</p>";
    ?>
</body>
</html>
