<?php 
$yes = filter_input(INPUT_POST, 'eco_car');
if ($yes == 'yes') {
    echo "придбай електромобіль";
} elseif ($yes == 'no') {
    echo "придбай бензиновий автомобіль";
}
?>