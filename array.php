<?php
$arr = array(1,2,3,4,5);
print_r($arr);
echo "<br>";

$arr[] = 6;
print_r($arr);
echo "<br>";

$arr2 = array("name"=>"saroj","age"=>20,"city"=>"delhi");

echo $arr2["name"];



$color[1] = "green";
$color[2] = "blue";
print_r($color);
 $arr = array(1,2,3,4,5);
 array_push($arr,6);
 array_pop($arr);
 unset($arr[3]);
 print_r($arr);
 echo "<br>";
 $arr = array_values($arr);
    print_r($arr);
 echo "<br>";

array_push($arr,7);
array_push($arr,8,9,10,11);
print_r($arr);
 echo "<br>";
 array_splice($arr,3,3,"saroj");
 print_r($arr);



 $ma = [
    [1,2,3],
    [4,5,6],
    [7,8,9,10,11]
 ];
 echo count($ma);
  echo count($ma[2]);
 print_r($ma);




 echo "<br>";
 echo "multidemensional array <br>";

 $ma = [
    [1,2,3],
    [4,5,6],
    [7,8,9,10,11]
 ];

for($i=0; $i<count($ma);$i++){
   for($j=0;$j<count($ma[$i]);$j++){

     echo $ma[$i][$j]."<br>";
     
}


}


echo "trying to use extract and for each in loop <br>";

$students = array(
    array("name"=>"Ram", "age"=>20, "course"=>"BCA"),
    array("name"=>"Shyam", "age"=>21, "course"=>"BBS")
);
foreach($students as $student){
    extract($student);
    echo "Name: $name, Age: $age, Course: $course <br>";
}
include "slice.php";
?>