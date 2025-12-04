<?php
$output = "";
if (isset($_POST["text"])) {
    $word = $_POST["text"];
    $reversed = "";
    for ($i = strlen($word) - 1; $i >= 0; $i--) {
        $reversed .= $word[$i];
    }
    $output = "Reversed: " . $reversed;
}
?>

<!DOCTYPE html>
<html>
<body>

<form method="post">
    <input type="text" name="text" placeholder="Enter a word" required>
    <button type="submit">Reverse</button>
</form>

<?php echo $output; ?>

</body>
</html>
