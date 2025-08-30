<?php
// Indexed array of size 10 using index number
$array = array();

// Fill array with values using index
for ($i = 0; $i < 10; $i++) {
    $array[$i] = $i; // index number ko hi value banaya
}

// Print the array
echo "Indexed Array of size 10:<br>";
for ($i = 0; $i < 10; $i++) {
    echo "Index $i => " . $array[$i] . "<br>";
}
?>
