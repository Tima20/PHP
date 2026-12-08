<?php
$name = "Tima";
print $name . " is learning PHP\n";

$fruit = "apple";
print $fruit . " juice is made from " . $fruit . "s\n";
$fruit = "orange";
print $fruit . " juice is made from " . $fruit . "s\n";
$happymes = "php is fun\n 😊 \n 😊 \n";
print $happymes;
$appleJuice = "apple juice is made from apples.\n";
print $appleJuice;
$appleJuice = str_replace("apple", "grafruit", $appleJuice);
print $appleJuice;
print str_repeat($appleJuice, 3);