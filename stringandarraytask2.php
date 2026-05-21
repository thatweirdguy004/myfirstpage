<?php
//Excercise 1
// my friend, it's a TRAGEDY ooh. 
$city = "lagos";
echo "length of lagos: " . strlen( $city );

// Excersise 2
$message = "welcome to php class";
echo "<br>";
echo "<hr>";
echo "message: " . strtoupper( $message );

$school = "yabatech";
echo "<br>";    
 echo "message: " . strtolower($school);
 

 // Excersise 4
 $text = "learning PHP is fun";
 echo "<br>";
 $newtext = str_replace("fun", "easy", $text );
 echo $newtext;

 // Exercise 5
 $word = "management";
 echo "<br>";   
 echo "first five letters: " . substr($word,0,5);
 
 
 // Exercise 6
 $word = "management";
 echo "<br>";
 echo "Display last three letters: " .substr( $word,7,9);


 // Exercise 7
 $name = "tayo";
 echo "<br>";
 echo "my name is $name";


 $course = "web development";
 echo "<br>";
 echo $course;
 echo "<br>";
 echo "length of course name: " . strlen($course);















?>