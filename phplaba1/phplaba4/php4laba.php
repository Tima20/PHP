<?php
$name = "Tim";
if (strlen($name) < 4) {
    print("This is a short name\n");
}

$laundryWeightKg = 8;
if ($laundryWeightKg < 9) {
    print("Fits in standard machine\n");
} else {
    print("Needs medium to large machine\n");
}

$vehicle = 'car';

print (match ($vehicle) {
    'bus' => "Beep Beep\n",
    'train' => 'Runs on tracks',
    'car' => 'Has at least three wheels',
    'helicopter' => 'Can fly',
    'bicycle' => "You never forget once you've learned",
    default => "You've chosen the road less traveled"
});

$userNameCorrect = true;
$passwordCorrect = false;

if ($userNameCorrect == true and $passwordCorrect == true) {
    print ("You are now logged in");
} else {
    print("Invalid credentials, please try again.");
}
//php php4laba.php