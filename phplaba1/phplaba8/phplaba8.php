<?php

$arr = ['Fred' => 1.82, 'Joelle' => 1.55, 'Robin' => 1.70];
foreach($arr as $key => $ar) {
    echo $key . "  ". $ar . "\n";
}

$arr2 = ['Back to the future' => ['duration'=> "     " . 116, 'leading actor' => 'Michael'],
        'The Fifth element' => ['duration'=> "     " . 126, 'leading actor' => 'Bruce Willis'],
        'Alien' => ['duration'=> "     " . 117, 'leading actor' => 'Sigourney Weaver']];

foreach($arr2 as $key => $ar2) {
    echo $key . " \n";
    foreach($ar2 as $key1 => $ar) {
        echo "    " . $key1 . "   ". $ar . "\n";
    }
}

$arrodd = [1, 3, 5, 7, 9];
$arreven = [2, 4, 6, 8];

$arr3 = [...$arreven ,...$arrodd];
sort($arr3);
foreach($arr3 as $ar) {
    echo  $ar . " ";
}
//php phplaba8.php