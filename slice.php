<?php
$a = [1,2,3,4,5,6,7,7,8,6];
print_r(array_slice($a, 5, -1, true));
array_splice($a,2,6,"saroj");
echo "<br>";
print_r($a);
?>