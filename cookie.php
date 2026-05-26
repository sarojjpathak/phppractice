 <?php
     if(isset($_POST["submit"]))
     {
        $value = $_POST["login"];

        if(isset($_POST["rememberme"])){
            setcookie("user",$value,time()+3600);
            echo "cookie set <br>";
        }
        if(isset($_COOKIE["user"])){
            echo "welcome".$_COOKIE["user"];
        }
     }
     ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="<?php  echo $_SERVER["PHP_SELF"]; ?>" method="POST">
    LOGIN      : <input type="text" name = "login"><br>
    REMEMBE ME :<input type="checkbox" name="rememberme">
    <button type="submit" name="submit">SUBMIT</button>
    

    </form>
</body>
</html>