<?php

$users = [
    ["email" => "ram@gmail.com"],
    ["email" => "sita@gmail.com"],
    ["email" => "hari@gmail.com"]
];

$newEmail = "sita@gmail.com"; 

$exists = false;

foreach ($users as $u) {
    if ($u["email"] === $newEmail) {
        $exists = true;
        break;
    }
}

if ($exists) {
    echo "Email already exists";
} else {
    echo "Email available";
}

?>
