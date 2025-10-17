<?php
$a = [4, 6, 9, 13, 18];
$selisihA = [];
for ($i = 1; $i < count($a); $i++) {
    $selisihA[] = $a[$i] - $a[$i - 1];
}

$nextSelisih1 = end($selisihA) + 1;
$nextSelisih2 = $nextSelisih1 + 1;
$a[] = end($a) + $nextSelisih1;
$a[] = end($a) + $nextSelisih2;

$b = [2, 2, 3, 3, 4];
$nextB1 = $b[count($b) - 1];
$nextB2 = $nextB1 + 1;
$b[] = $nextB1;
$b[] = $nextB2;

$c = [1, 9, 2, 10, 3];

$nextC1 = 4;
$nextC2 = 11;
$c[] = $nextC2; 
$c[] = $nextC1; 

echo "Hasil deret:\n";
echo "a. " . implode(" ", $a) . "\n";
echo "b. " . implode(" ", $b) . "\n";
echo "c. " . implode(" ", $c) . "\n";
?>
