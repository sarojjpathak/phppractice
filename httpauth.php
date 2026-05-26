<?php
$conn = mysqli_connect("localhost","root","","students");
if(!$conn){
    die('connection failed'.mysqli_connect_error());
}


$username="saroj";
$password ="123";
if(isset($_SERVER['PHP_AUTH_USER'])&& isset($_SERVER['PHP_AUTH_PW'])){
    $user1 = $_SERVER['PHP_AUTH_USER'];
    $pass1 = $_SERVER['PHP_AUTH_PW'];
    $sql = "SELECT user,pass FROM auth WHERE user='$user1' AND pass='$pass1'";
    $result = mysqli_query($conn,$sql);
    if(mysqli_num_rows($result))
        {
            echo "login sucessfull";
        }
    else{
        header('WWW-Authenticate: Basic realm="My Website"');
header('HTTP/1.0 401 Unauthorized');
die('please enter user and pass');

    }

}

else{
header('WWW-Authenticate: Basic realm="My Website"');
header('HTTP/1.0 401 Unauthorized');
die('please enter user and pass');


}


?>