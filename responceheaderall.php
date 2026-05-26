<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];

    // SIMPLE VALIDATION
    if (empty($name) || empty($email)) {

        // ❌ ERROR: redirect back after 3 seconds
        header("Refresh: 3; url=responceheaderall.php");
        echo "Please fill all fields... Redirecting back";
        exit;

    } else {

        // ✔ SUCCESS: redirect instantly
        header("Location: sucess.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Simple Form</h2>

<form method="POST">

Name: <input type="text" name="name"><br><br>
Email: <input type="text" name="email"><br><br>

<input type="submit" value="Submit">

</form>

</body>
</html>