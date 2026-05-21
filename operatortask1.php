<?php

$a =30;
$b = 20;

echo "addition 20 + 30=" . ($a + $b) . "<br>";
echo "subtraction" . ($a - $b) . "<br>";
echo "multiplication" . ($a * $b) . "<br>";
echo "division" . ($a / $b) . "<br>";
echo "modulus". ($a % $b) . "<br>" . "<br>";


// task 2 demonstrate logical comparisons 
$age =44;

if ($age >= 18) {
    echo "you're an adult.";
} else {
    echo "you are underage.";
}

echo "<br>"  . "<hr>" . "<br>";

$score =99;

if ($score >= 50 && $score <= 100) {
    echo "you passed!";
} else {
    echo "you failed";
}

echo "<br>" . "<br>";


$n =40;
$n +=3;
echo$n;

echo "<br>";
$n = 40;
$n -=3;
echo $n;
echo "<br>";
$n = 40;
$n *= 3;
echo $n;
echo "<br>" . "<br>";

var_dump(5 == "20");
echo "<br>";
var_dump(5 === "20"); //false








?>