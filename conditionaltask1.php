<?php
// exercise 1

$age = "18";

if ($age >= 18) {   
    echo"you can register";
} else  {
    echo "you're too young";
}
echo"<br>";

// excercise 2

$username = "admin";
if ($username == "admin") {
    echo "Welcome Admin!";
} else {
    echo "Access Denied";
}
echo "<br>";

// exercise 3 

$marks = "49";
if ($marks >=90) {
    echo "Excellent";
} elseif ($marks >= 70) {
    echo "Good";
} elseif ($marks >= 50) {
    echo "Pass";
}
else {
    echo "fail";
}
echo "<br>";
echo "<br>";
    
// Excersice 4

$balance = 500;
if ($balance >= 1000) {
    echo "you can withdraw";
} else {
    echo "Insufficient Balance";
}
echo "<br>";
echo "<br>";

// excersice 5
$month = "december";

switch ($month) {
    case "december":
        echo "Christmas";
        break;
    case "January":
        echo "New Year";
        break;
    default:
    echo "Regular Month";
    echo  "<br>";

}












?>