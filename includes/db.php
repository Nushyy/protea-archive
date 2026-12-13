<?php

//db creds
$host = "localhost";
$username = "root";
$password = "";
$database = "protea_archive";

//connection PHP to MySQL
$conn = mysqli_connect($host, $username, $password, $database);

//stop if connection fails
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

?>