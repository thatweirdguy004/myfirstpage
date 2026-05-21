<?php

//create a "my family member" program

  $familyname="thatweirdguy!";
  $relationship="single";
  $familyage= 34;
  $occupation="business owners";
  $ismarried= false;

  if ($ismarried == true) {
    $ismarried= "married";
  } else {
    $ismarried= "single";
  }

  echo "family member name: $familyname";
  echo "<br>";
  echo"<hr>";
  echo "relationship: $relationship";
  echo "<br>";
  echo"<hr>";
  echo "age: $familyage";
  echo "<br>";
  echo "<hr>";
  echo "occupation: $occupation";
  echo "<br>";
  echo "<hr>";
  echo "marital status: $ismarried";



  ?>
