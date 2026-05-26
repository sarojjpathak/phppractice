<?php
$conn = mysqli_connect("localhost","root","","students");
if(!$conn){
    die("connection failed".mysqli_connect_error());
}
echo "connection sucessful...<br>";
$sql = "SELECT * FROM STUDENT";
$result = mysqli_query($conn,$sql);
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id'] . " - " . $row['name'] . "<br>";
}



?> 