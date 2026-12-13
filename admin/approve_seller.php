<?php
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

$id = $_GET['id'];

//approve verification
$sql = "
UPDATE seller_verifications
SET verification_status = 'approved'
WHERE verification_id = $id
";

mysqli_query($conn, $sql);

//mark user as verified
$sql2 = "
UPDATE users
JOIN seller_verifications
ON users.user_id = seller_verifications.seller_id

SET users.verified = 1

WHERE seller_verifications.verification_id = $id
";

mysqli_query($conn, $sql2);

//redirect back
header("Location: verify_sellers.php");
exit();
?>