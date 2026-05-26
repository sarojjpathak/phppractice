<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="crudhandler.php" method = "POST">
    ID :<input type="number" name = "id"><br>
    NAME : <input type="text" name="name"><br>
    SALARY : <input type="number" name= "salary"><br><br>
    <button type="submit" name="submit">SUBMIT</button>
    <button type="submit" name="delete">DELETE</button>
    <button type="submit" name="update">UPDATE</button>


    </form>
</body>
</html>