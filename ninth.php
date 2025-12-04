<?php
$output = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST["password"];
    $errors = [];

    if (strlen($password) < 8) $errors[] = "Password must be at least 8 characters.";
    if (!preg_match('/[0-9]/', $password)) $errors[] = "Password must contain at least one number.";
    if (!preg_match('/[\W_]/', $password)) $errors[] = "Password must contain at least one special character.";

    if (empty($errors)) {
        $output = "<p style='color:green;'>Password is valid.</p>";
    } else {
        $output = "<p style='color:red;'>" . implode("<br>", $errors) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<form method="post">
    <input type="password" name="password" placeholder="Enter password">
    <button type="submit">Check</button>
</form>

<?php echo $output; ?>

</body>
</html>
