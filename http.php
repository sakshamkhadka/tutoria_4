<?php
echo "Your Name: saksham khadka<br>";

echo "Today's Date: " . date("Y-m-d") . "<br>";

$hour = date("H");

if ($hour < 12) {
    echo "It is morning.";
} elseif ($hour < 18) {
    echo "It is afternoon.";
} else {
    echo "It is evening.";
}
?>
