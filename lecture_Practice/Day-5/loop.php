<?php

// while loop

$a = 1;

echo "<h1>while Loop</h1>";

while( $a <= 10) {
    echo "$a &nbsp;";
    $a++;
}

// do while loop

$a = 1;

echo "<h1>do while Loop</h1>";

do {
    echo "$a &nbsp;";
    $a++;
} while( $a <= 10); 

// For loop

echo "<h1>For Loop</h1>";

for($a = 1; $a <= 10; $a++) {
    echo "$a &nbsp;";
}
    
echo "<h1>Even numbers</h1>";

for($a = 1; $a <= 20; $a++) {
    if($a % 2 == 0) {
        echo "$a &nbsp;";
    }
}

echo "<h1>Odd numbers</h1>";

for($a = 1; $a <= 20; $a++) {
    if($a % 2 != 0) {
        echo "$a &nbsp;";
    }
}

echo "<h1>Multiplication Table</h1>";

for($a = 1; $a <= 10; $a++) {
    echo "<h3>Table of $a</h3>";
    for($b = 1; $b <= 10; $b++) {
        echo "$a x $b = " . ($a * $b) . "<br>";
    }
}

echo "<h1>1. Patterns</h1>";

for($a = 1; $a <= 5; $a++) {
    for($b = 1; $b <= $a; $b++) {
        echo "* ";
    }
    echo "<br>";
}

echo "<h1>2. Patterns</h1>";

for($a = 5; $a >= 1; $a--) {
    for($b = 1; $b <= $a; $b++) {
        echo "* ";
    }
    echo "<br>";
}

?>