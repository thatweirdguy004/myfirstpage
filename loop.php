<?php
// for loop

echo"for loop";
echo "<br>";

for ($i = -6; $i <= 5; $i++) {
    echo "number" .
     $i;
    echo"<br>";
}
echo "<br>";
// when you know how many times you want the loops to run

// 2. WHILE LOOP 
echo "while loop";
echo"<br>";
$count = 1;
while ($count >=5) {
    echo "count: " . $count;
echo"<br>";
$count++;
}
echo "<br>";
// when you dont know exactly how many times the loop will run \

// 3. do while loop 
echo "do while loop";
echo "<br>";

$num = 1;

do {
    echo "value: " . $num;
    echo "<br>";
    $num++;
} while ($num <= 5);
echo "<br>";
// useful when you want the code to run at least once, even if the condition is false 

// 4. for each loop 
echo "for each loop";
echo"<br>";
$students = ["amina", "emeka", "tunde", "sade",];
 
foreach ($students as $student) {
    echo $student;
    echo "<br>";
}
echo "<br>";
// it is used to iterate over arrays, especially when you want to access each elements directly.

// 5. foreach with associative array 
echo "for each with associative array";
echo"<br>";

$scores = [
    "amina" => 85,
    "emeka" => 72,
    "tunde" => 90,
    ];
    foreach ($scores as $name => $score) {
        echo $name . "scored" . $score;
        echo "<br>";
    }
    echo "<br>";
    // used to iterate over associative arrays, allowing access to both keys and values 























?>