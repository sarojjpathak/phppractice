<?php
 $a = 20;
 $name = "saroj";
 $p = printf("the value is %d and name is %s",$a,$name);
 echo $p;

 
$name = "PHP";
$d = 20;
var_dump( "Hello, " . $name );
var_dump( $d );


$str = "Hello, World!";
$a =" <a href='#'>hello</a> <i>world</i>";
echo htmlspecialchars($a);


 echo ucwords("hello WOrld");
 echo strpos("Hello World world World", "World");//6
 echo strrpos("Hello World world World", "World <br>");
 $str = "Hello, World! how is the world is world ok php";
 
 echo str_replace("world", "PHP", $str);
 echo "<br>";
 echo str_ireplace("world", "php", $str);;
?>