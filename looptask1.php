<?php
// excersise 1
echo"for loop";
echo "<br>";
for ($i = 1; $i < 10; $i++) {
    echo $i;
    echo "<br>";
}
echo "<br>";
echo "<hr>";

// excercise 2
echo "while loop";
echo "<br>";
$count = 5;
while ($count<=10) {
    echo "count: " . $count;
    $count++;
    echo "<br>";
}
echo "<br>";
echo "<hr>";

// excercise 3
echo "for each loop";
echo "<br>";
$fruits = ["banana", "mango","apple","pineapple","watermelon"];

foreach ($fruits as $fruit) {
    echo $fruit;
    echo "<br>";
}
echo "<br>";
echo "<hr>";

// excersise 4
echo "loop";
$students = ["dami","akanni","anu","dan","aisha"];
foreach ($students as $student) {
    echo $student;
    echo "<br>";
}
echo "<br>";
    echo "<hr>";

// exercise 5
echo "associative array";
echo "<br>";

$prices = [
    "rice" => 500,
    "beans" => 400,
    "yam" => 800
    ];
    foreach ($prices as $name => $price) {
        echo $name .
        " sold " .
         $price;
        echo "<br>";
    }




































?>