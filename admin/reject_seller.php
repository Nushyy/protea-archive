<?php
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

$id = $_GET['id'];

//reject seller
$sql = "
UPDATE seller_verifications
SET verification_status = 'rejected'
WHERE verification_id = $id
";

mysqli_query($conn, $sql);

header("Location: verify_sellers.php");
exit();
?>