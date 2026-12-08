<?php

$colors = [
    ["red", "blue", "yellow"],
    ["white", "black", "green"],
    ["orange", "purple", "pink"]
];

foreach($colors as $key => $color) {
}

echo  "\n" . array_pop($colors) . " ";
var_dump($colors);

$ages = [23, 31, 55];

var_dump(count($ages));

$f = 0;

foreach($ages as $age) {
    $f += $age;
}

echo " " . $f/count($ages);
//php phplaba7.php