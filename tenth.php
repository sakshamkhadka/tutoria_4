<?php
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n1 = $_POST["num1"];
    $n2 = $_POST["num2"];
    $op = $_POST["op"];

    switch ($op) {
        case "add":
            $result = "Result: " . ($n1 + $n2);
            break;
        case "sub":
            $result = "Result: " . ($n1 - $n2);
            break;
        case "mul":
            $result = "Result: " . ($n1 * $n2);
            break;
        case "div":
            if ($n2 == 0) {
                $result = "Cannot divide by zero.";
            } else {
                $result = "Result: " . ($n1 / $n2);
            }
            break;
        default:
            $result = "Invalid operation.";
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<form method="post">
    <input type="number" name="num1" placeholder="First number" required><br><br>
    <input type="number" name="num2" placeholder="Second number" required><br><br>

    <select name="op" required>
        <option value="add">Add</option>
        <option value="sub">Subtract</option>
        <option value="mul">Multiply</option>
        <option value="div">Divide</option>
    </select>

    <br><br>
    <button type="submit">Calculate</button>
</form>

<?php echo $result; ?>

</body>
</html>
