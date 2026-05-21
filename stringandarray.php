<?php
//strings are characters enclosed in quotation marks 
// arrays is a kind of ariable that can contain multiple values for a single variabe 
// in arrays values starts from 0
// use "foreach" if you want to echo everything once 
// strlen counts yourvariable
// str_replace replaces yout string


$name = "damilare";
echo"length of name: " . strlen( $name );
// output 8

// 2. str_replace () -replace text in a string
// this function a word in a string with another word 

$greeting = "hello john";
$newgreeting = str_replace("damilare","john", $greeting );

echo "<br>";
echo "new greeting: " . $newgreeting;
// output: hello damilare

//3. substr()- extract part of a string 
// this function extracts part of a string starting from the beginning 

$text = "programming";
// subtracting, start_position, length 

echo "<br>";
echo "first 4 letters: " . substr( $text,0,4);
// output: prog 


//4. substr () from the end of the word 

echo "<br>";
echo "last three letters: ". substr( $text, -3);

//5. strtoupper() - convert text to uppercase 

$word = "php";
echo "<br>";
echo "uppercase: " . strtoupper( $word );
// output: PHP

//indexed array (uses numbers as keys)

$students =["amina","emeka","tunde","sade","chinedu"];
echo "<br><br>students list: ";
print_r($students);

// accessing individual elements

echo "<br>";
echo "first student: " . $students[0];
// output: amina

echo "<br>";
echo "third student: " . $students[3];

//associative array (uses custon keys)

$studentscores = [
    "amina" => 85,
    "emeka"=> 72,
    "tunde"=> 90,
    "sade"=> 78,
    "chinedu"=> 88,
];

echo "<br>";
echo "tunde's score: ". $studentscores["tunde"];
//output:85


//1. count () - count the number of items in an array

echo "<br>";
echo "total students: ". count($students);
// output: 5

// array_push() - add an item to an array

array_push($students, "bola");

echo "<br>students after bola: ";
print_r($students);

//3. array_merge() - combine two arrays 

$morestudents = ["femi","ngozi","dami","wonu"];

$allstudents = array_merge($students, $morestudents);

echo "<br>all students combined: ";
print_r($allstudents);
















?>