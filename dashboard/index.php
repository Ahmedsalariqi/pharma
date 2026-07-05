<?php session_start();
require('admin/dbconnect.php');
$select_user = $conn->prepare("SELECT * FROM tbl_user WHERE user_id = ? ");
$select_user->execute([$_SESSION['id']]);
$row = $select_user->fetch(PDO::FETCH_ASSOC);
if ($row['role_id'] != '1' or empty($_SESSION['id'])) {
    header('location:../');   
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>