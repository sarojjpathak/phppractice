<?php
session_start();
require 'navbar.php';

if (isset($_SESSION['user'])) {
    echo "Welcome " . $_SESSION['user'];
} else {
    echo "User not logged in";
}
?>