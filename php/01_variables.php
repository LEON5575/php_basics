<?php 
$name = "user1";
$age = 1;
$isReal = true;
$money = 90.99;
$salary = null;

//echo $name ."<br>". $age ."<br>".  $money ."<br>". $salary ."<br>". $isReal."<br>";
 //echo "<h1>Helo {$name} </h1>";

 //print type of a variable
//  echo "<h1>".gettype($name)."</h1>";
//  echo "<h2>".gettype($age)."</h2>";
//  echo "<h3>".gettype($salary)."</h3>";

//string functions
 $s = "HelloWorld";
 echo strtolower(string: $s);
 echo "<br>";
 echo strtoupper(string: $s);
  echo "<br>";
 echo str_replace("Hello","Bye",$s);
?>     