<?php
echo "area of a rectangle";
echo "<br>";
function multiply ($a, $b) {
    return $a * $b;
}
echo "length: 10" . 
        "<br>" .
        "breadth: 12";
echo "<br>";
$result = multiply (10,12);
echo "the area is: " . 
$result;
echo "<hr>";

// exercise 2
function checkevenorodd ($number) {
    if ($number %2== 0) {
        return "$number is even";
    } else {
        return "$number is odd";
    }
}
echo "<br>";
echo checkevenorodd(2);
echo "<hr>";

// exercise 3
function reversestring ($text) {
    return strrev($text);
}
echo reversestring("OLUWADAMILARE");
echo "<br>";
echo "<hr>";

// exercise 4
function largestnumber ($a, $b, $c) {
    $largest = $a;
    if ($b > $largest) {
        $largest = $b;
    }
    if ($c > $largest) {
        $largest = $c;
    }
    return $largest;
}
    echo largestnumber (1, 3, 5);
    echo "<br>";
    echo "<hr>";

    // exercise 5
    function calculategrade ($marks) {
        if ($marks >= 90) {
            return "A";
        } elseif($marks >= 80) {
            return "B";
        } elseif ($marks >= 70) {
            return "C";
        } elseif ($marks >= 60) {
            return "D";
        } elseif ($marks >= 50) {
            return "E";
        } else {
            return "F";
        }
    }
    $students = [
        "DAMILARE" => 95,
        "TRACY" => 84,
        "QUAM" => 74,
        "CHLOE" => 67,
        "EMMA"  => 58,
        "DANIEL"=> 49
    ];

    foreach ($students as $student => $mark) {
        echo $student . 
         ": " . 
          calculategrade($mark) .
           "<br>";      
    }

        























?>