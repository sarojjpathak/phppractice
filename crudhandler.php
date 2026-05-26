<?php
$conn = mysqli_connect("localhost","root","","students");
if(!$conn){
die("connection not sucessfully".mysqli_connect_error());

}
echo "connection sucessfull";
echo "<br>";


if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $id = $_POST["id"];
         $name = $_POST["name"];
          $salary = $_POST["salary"];
    }



//insert data C
if(isset($_POST["submit"])){
$sql = "INSERT INTO employee (id,name,salary) VALUES($id,'$name',$salary)";
if(mysqli_query($conn,$sql)){
    echo "inserted successfully";
    echo "<br>";
}


}
//delete
if(isset($_POST["delete"])){
$sql = "DELETE FROM employee WHERE id=$id";
if(mysqli_query($conn,$sql)){
    echo "deleted successfully";
    echo "<br>";
}}


//update
if(isset($_POST["update"])){
$sql = "UPDATE employee SET salary=$salary WHERE id=$id";
if(mysqli_query($conn,$sql)){
    echo "updated successfully";
    echo "<br>";
}}


$sql="SELECT * FROM employee";
$result = mysqli_query($conn,$sql);
while($row =mysqli_fetch_assoc($result)){
echo"<br>";
echo "id :".$row["id"]."<br>";
echo "name :".$row["name"]."<br>";
echo "salary :".$row["salary"]."<br>";

}

echo "helllooooooooooo";

?>