<?php
$result = "";
if (isset($_POST["sentence"]) && $_POST["sentence"] !== "") {
    $text = mb_strtolower(trim($_POST["sentence"]), "UTF-8");
    $count = 0;
    $vowels = ['a','e','i','o','u'];
    $len = mb_strlen($text, "UTF-8");
    for ($i = 0; $i < $len; $i++) {
        $ch = mb_substr($text, $i, 1, "UTF-8");
        if (in_array($ch, $vowels, true)) {
            $count++;
        }
    }
    $result = "Number of vowels: " . $count;
}
?>

<!DOCTYPE html>
<html>
<body>

<form method="post">
    <input type="text" name="sentence" placeholder="Enter a sentence" required>
    <button type="submit">Count Vowels</button>
</form>

<?php echo $result; ?>

</body>
</html>
