<?php
$age = intval(filter_input(INPUT_POST, 'age'));
$age += 1; 
echo $age;
?>