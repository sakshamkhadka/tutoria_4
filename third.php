<?php
$result = "";
if (isset($_POST["num"])) {
    $n = $_POST["num"];
    $result .= "<h3>Multiplication Table of $n</h3>";
    for ($i = 1; $i <= 10; $i++) {
        $result .= "$n x $i = " . ($n * $i) . "<br>";
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<form method="post">
    <input type="number" name="num" placeholder="Enter a number" required>
    <button type="submit">Generate</button>
</form>

<?php echo $result; ?>

</body>
</html>
