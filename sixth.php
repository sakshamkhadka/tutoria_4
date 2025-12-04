<?php
$output = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $age = trim($_POST["age"]);
    $lang = trim($_POST["lang"]);
    $errors = [];

    if ($name == "") $errors[] = "Name is required.";
    if ($age == "" || !is_numeric($age) || $age <= 0) $errors[] = "Valid age is required.";
    if ($lang == "") $errors[] = "Favorite language is required.";

    if (empty($errors)) {
        $output = "<h3>User Info Preview</h3>
                   Name: $name<br>
                   Age: $age<br>
                   Favorite Language: $lang";
    } else {
        $output = implode("<br>", $errors);
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<form method="post">
    <input type="text" name="name" placeholder="Enter name" required><br><br>
    <input type="number" name="age" placeholder="Enter age" required><br><br>
    <input type="text" name="lang" placeholder="Favorite programming language" required><br><br>
    <button type="submit">Submit</button>
</form>

<?php echo $output; ?>

</body>
</html>
