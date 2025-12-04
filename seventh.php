<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);

    if ($name == "" || $email == "") {
        $message = "<p style='color:red;'>All fields are required.</p>";
    } else {
        $message = "<p style='color:green;'>All good!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<form method="post">
    <input type="text" name="fullname" placeholder="Full Name"><br><br>
    <input type="email" name="email" placeholder="Email"><br><br>
    <button type="submit">Submit</button>
</form>

<?php echo $message; ?>

</body>
</html>
