<?php

// $file = __DIR__ . "/limerick.txt";

// $limerick = ["Hickory, dickory, dock!" . "\n", "The mouse ran up the clock.". "\n", "The clock struck one -". "\n", "The mouse ran down.". "\n", "Hickory, dickory, dock!"];

// foreach ($limerick as $lime) {
//     file_put_contents($file, $lime, FILE_APPEND);
//     print $lime ."\n";
// }

$file2 = "https://jsonplaceholder.typicode.com/todos/1";

$f = json_decode(file_get_contents($file2));
var_dump($f);

// $dir = __DIR__ . '/data/';
// $fileNamePattern = '*.txt';
// $files = glob($dir . $fileNamePattern); // 1

// $outputFile = __DIR__ . '/total.txt';
// touch($outputFile);
// unlink($outputFile);

// $total = 0;
// $mainarr = [];
// foreach ($files as $file) { // 2
//     $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
//     foreach ($lines as $line) {
//         $data = explode(' ', $line);
//         foreach($data as $smalldata) {
//             array_push($mainarr, $smalldata);
//         }
//     }
// }
// $cleaned = array_values(array_filter($mainarr, function($value) {return trim($value) !== '';}));
// $result = array_combine(range(1, count($cleaned)), $cleaned);
// print_r($result);

// for ($i = 1; $i < count($result); $i += 3) {
//     $firstName = $result[$i];
//     $lastName = $result[$i + 1];
//     $score = intval($result[$i + 2]);

//     $outputFileHandle = fopen($outputFile, 'a');
//     fwrite($outputFileHandle, "Player = $firstName $lastName / Score = $score\n"); // 3
//     fclose($outputFileHandle);
//     $total += $score;
// }
// $outputFileHandle = fopen($outputFile, 'a');
// fwrite($outputFileHandle, "total of all scores = $total\n");
// fclose($outputFileHandle);
// print file_get_contents($outputFile);

// //phplaba9\phplaba9.php