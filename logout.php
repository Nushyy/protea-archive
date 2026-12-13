<?php
//start session
session_start();

//destroy session
session_destroy();

//return to login page
header("Location: login.php");
?>