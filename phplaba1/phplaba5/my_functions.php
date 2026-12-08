<?php
function capital_T(string $character = 'T', string $spacer = ' '): void {
    print(str_repeat($character, 15). "\n");
    for ($i = 0; $i < 8; $i++) {
        print(str_repeat($spacer, 7) . $character . str_repeat($spacer, 7)."\n");
    }
}

function which_is_larger (int|float|NULL $a, int|float|NULL $b): int|float|NULL
{
    if ($a > $b) {
        return $a;
    } else if ($a < $b) {
        return $b;
    } else {
        return NULL;
    }
}
