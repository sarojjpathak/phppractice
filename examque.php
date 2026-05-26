<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <style>
        table{
            border-collapse: collapse;
            
        }
        table tr td, table tr th{
            padding: 10px;
        }
        </style>
</head>
<body>
    <h1> Table for studnts details</h1>
    <table border="1">
        <caption>Students Details</caption>
        <tr>
            <th>Name</th>
            <th>Age</th>
            <th>City</th>
        </tr>


        <?php

$students = array(
    array("name"=>"Ram", "age"=>20, "course"=>"BCA"),
    array("name"=>"Shyam", "age"=>21, "course"=>"BBS")
);
foreach($students as $student){
    extract($student);
    echo "<tr>
      <td>$name</td>
        <td>$age</td>
        <td>$course</td>
    </tr>";
}
?>
        </table>
        
</body>
</html>