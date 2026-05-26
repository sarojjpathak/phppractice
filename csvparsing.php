<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<table border ="1">

<tr>
    <th>NAME</th>
    <th>AGE</th>
    <th>CITY</th>
</tr>


    <?php
$file = fopen("data.csv","r");
while(($data=fgetcsv($file)) != false){

    echo "<tr><td>".$data[0]."</td>";
     echo "<td>".$data[1]."</td>";
      echo "<td>".$data[2]."</td></tr>";
   
}
?>
</table>
</body>
</html>