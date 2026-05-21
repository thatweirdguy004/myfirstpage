<?php

//*

//1. create an array of five fruits 
//2. print the first fruit 
//3. print the third fruit 
//. add a new fruit to the array 
//5. count the total fruits 


$fruits = ["mango","orange","pineapple","apple","banana"];
echo "<br>fruits list: " ;
print_r($fruits);


echo "<br>";
echo "first fruit: " . $fruits[0];

echo "<br";
echo "third fruit: " . $fruits[2];


array_push($fruits,"cherry");

echo "<br>";        
echo "total number of fruits: " . count($fruits) ."<br>";





























?>