<?php
$name = $email = $password = $confirm_password = "";
$name_err = $email_err = $password_err = $confirm_password_err = "";
$show_preview = false;
$password_strength = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["name"]))) {
        $name_err = "Name is required";
    } else {
        $name = trim($_POST["name"]);
    }

    if (empty(trim($_POST["email"]))) {
        $email_err = "Email is required";
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $email_err = "Invalid email format";
    } else {
        $email = trim($_POST["email"]);
    }

    if (empty($_POST["password"])) {
        $password_err = "Password is required";
    } else {
        $password = $_POST["password"];
        $strength_score = 0;
        if (strlen($password) >= 8) $strength_score++;
        if (preg_match("/[A-Z]/", $password)) $strength_score++;
        if (preg_match("/[a-z]/", $password)) $strength_score++;
        if (preg_match("/[0-9]/", $password)) $strength_score++;
        if (preg_match("/[\W]/", $password)) $strength_score++;
        $password_strength = $strength_score >= 4 ? "Strong" : "Weak";
    }

    if (empty($_POST["confirm_password"])) {
        $confirm_password_err = "Confirm password is required";
    } elseif ($_POST["confirm_password"] !== $password) {
        $confirm_password_err = "Passwords do not match";
    } else {
        $confirm_password = $_POST["confirm_password"];
    }

    if (empty($name_err) && empty($email_err) && empty($password_err) && empty($confirm_password_err)) {
        $show_preview = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Registration Preview</title>
</head>
<body>
<form method="post" action="">
    <input type="text" name="name" placeholder="Name" value="<?= htmlspecialchars($name) ?>">
    <span><?= $name_err ?></span><br>
    <input type="text" name="email" placeholder="Email" value="<?= htmlspecialchars($email) ?>">
    <span><?= $email_err ?></span><br>
    <input type="password" name="password" placeholder="Password">
    <span><?= $password_err ?></span><br>
    <input type="password" name="confirm_password" placeholder="Confirm Password">
    <span><?= $confirm_password_err ?></span><br>
    <button type="submit">Preview</button>
</form>

<?php if ($show_preview): ?>
    <h2>Registration Preview:</h2>
    <p>Name: <?= htmlspecialchars($name) ?></p>
    <p>Email: <?= htmlspecialchars($email) ?></p>
    <p>Password Strength: <?= $password_strength ?></p>
<?php endif; ?>
</body>
</html>
