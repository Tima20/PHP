<?php
$i = 21;
for (; $i >= 2; $i--) {
    $odd = ($i % 3);
    if ($odd) {
        continue;
    }
    print($i . " ");
}
//php phplaba6.php