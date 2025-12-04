<?php
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    if ($email == "") {
        $result = "<p style='color:red;'>Email is required.</p>";
    } else {
        $hasAt = strpos($email, "@");
        $hasDot = strpos($email, ".");
        
        if ($hasAt !== false && $hasDot !== false && $hasAt > 0) {
            $result = "<p style='color:green;'>Email looks okay.</p>";
        } else {
            $result = "<p style='color:red;'>Email format incorrect (basic check).</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<form method="post">
    <input type="text" name="email" placeholder="Enter email">
    <button type="submit">Check</button>
</form>

<?php echo $result; ?>

</body>
</html>
