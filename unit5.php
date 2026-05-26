<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
form{
    height : 200px;
    width : 170px;
    border : 2px solid rgba(52, 56, 57, 0.24);
    padding : 10px;
    background: #2c8c9d79;
    border-radius:20px;
    color: white;
    display:flex;
    flex-direction:column;

}
button{
 border:2px solid rgba(13, 72, 55, 0.54);
 border-radius:30px;
 background:blue;

}
body{
    background:rgb(11, 10, 26);
    display : flex;
    justify-content:center;
    align-item: center;
    align-content:center;
    padding-top:20%;
}

    </style>
</head>
<body>
    <form action="handler.php" method="post">
    <label for="user">User Name :</label>
    <input type="text" name="user"  placeholder="Username...."> <br>
     <label for="pass">Password :</label>
    <input type="password" name="pass"  placeholder="Pass***"> <br>
     <button value="submit">Submit</button>

    </form>
</body>
</html>