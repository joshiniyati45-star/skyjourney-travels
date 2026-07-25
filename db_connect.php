<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "skyjourney_db";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
<?php

$conn = mysqli_connect("localhost","root","","skyjourney_db");

if(!$conn)
{
    die("Connection Failed");
}

?>