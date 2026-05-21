<?php
// exercise7 
echo"for loop";
echo "<br>";
$i = 1;

for ($i = 1; $i <= 20; $i++) {
    if ($i %2== 0)
    {
    echo $i;
    echo "<br>";
}
}
echo "<hr>";
echo "<br>";

// exercise 8
echo "while loop";
echo "<br>";
$i = 10;

while ($i >= 1) {
    echo $i;
    echo "<br>";
 $i--;
}
echo "<br>";
echo "<hr>";

// exercise 9
echo "for each loop";
echo "<br>";
$colors = ["green","white","blue","orange","pink","purple"];

foreach ($colors as $color) {
    echo $color;
    echo "<br>";
}
echo"<hr>";

// exercise 10
echo "if else";
echo "<br>";
for ($i = 1; $i <= 10; $i++) 
    if ($i %2== 0) {
        echo $i .
        "even" .
        "<br>";
    } else {
        echo $i .
        "odd" . 
        "<br>";
    }
echo "<hr>";

// exercise 11
$items = [
    "tables" => 25000,
    "chairs" => 30000,
    "phones" => 1000000,
    "laptops" => 2500000,
    "apartment" => 5000000
];

$total = 0;
foreach ($items as $item) {
    $total += $item;
} 
echo "total cost is: " . 
$total;
echo"<br>";
echo "<hr>";

// exercise 12
for ($i = 5; $i >= 1; $i--) {
    echo $i .
    "<br>";
}
echo "Blastoff!!!";
echo "<br>";
echo "<hr>";

// exercsie 13
$animals = ["elephant", "tiger", "ostrich", "esther","lion"];
$vowels = ["a","e","i","o","u"];
foreach ($animals as $animal) {
    $firstletter = ($animal [0]);
if(in_array($firstletter, $vowels)) {
    echo "animals that starts witth a vowel";
}
}



























?>