<?php 
// conditional statemenns are used in making decisions, there are some conditions with more than two outcomes.
// in cases or scenareos where te outcomes are more than one 


// IF statement 
echo"if statement example: ";
echo "<br>";

$loggedin = false;

if ($loggedin) {
    echo "welcome back user!";
} else {
    echo "no user found";
}

    echo "<br>";

// ELSE-IF statement 
echo "password check example: ";
$password = "12345";
if ($password = "12345") {
    echo "access granted";
} else {
    echo "access denied";
}
echo "<br>";  
echo "<br>";


//3. ELSE-IF STATEMENT 
echo "--Admission Eligibility Example--";
echo "<br>";
$score = "15";

if ($score >=80 ) {
    echo "Admission: Very High Chance";
    echo "<br>";
} elseif ($score >= 60) {
    echo "Admission Possible";
    echo "<br>";
} elseif ($score>=50) {
    echo "Admission: Low chance";
    echo "<br>";
} else {
    echo "Admission: NOT QUALIFIED";
}
echo "<br>";

// shopping discount example 

echo "--Switch Example (traffic light)--";
echo "<br>";

$light = "Green";

switch ($light) {
    case "red":
        echo "stop";
        echo "<br>";
        break;

        case"yellow":
            echo "get ready";
            echo "<br>";
            break;

            case "Green":
                echo "Go";
                echo "<br>";
            break;

        default:
        echo "Invalid traffic Signal";
        echo "<br>";
}

echo "<br>";



















?>