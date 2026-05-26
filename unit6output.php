
<?php

$conn = mysqli_connect("localhost","root","","students");
if(!$conn){
    echo "connection failes".mysqli_connect_error();
}
else{
    echo "connection sucessful...<br>";
}




if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST["name"];
    $id = $_POST["id"];

}
$sql = "INSERT INTO STUDENT (id,name) VALUES ('$id','$name')";
if(mysqli_query($conn,$sql)){
    echo "inserted sucessfully...";
}
$sql = "SELECT * FROM STUDENT";
$result = mysqli_query($conn,$sql);
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id'] . " - " . $row['name'] . "<br>";
}







?>