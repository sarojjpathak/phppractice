<!-- <?php

$arr = ['saroj', 'suman', 'sujan', 'sujita'];
echo "for loop <br>";
for($i = 0 ; $i<10 ; $i++){

echo $i."<br>";



}
echo "while loop <br>";
$i=0;
while($i<10){
echo $i."<br>";
$i++;
}
$i = 0;
echo "do while loop <br>";
do{
echo $i."<br>";
$i++;
} while($i<10);

echo "foreach loop <br>";

foreach($arr as $value){
echo $value."<br>";
}
echo "break when i = 5 <br>";
for($i = 0 ; $i<10 ; $i++)
{

echo $i."<br>";
if($i == 5){
break;
}

}


echo "continue when i = 5 <br>";
for($i = 0 ; $i<10 ; $i++)
{

echo $i."<br>";
if($i == 5){
continue;
}

}
?>
 -->
<?php
 
include 'testing.php';
include 'testing1.php';
require_once 'testing.php';
require_once "testing.php";
require 'testing2.php';

?>
