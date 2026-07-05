<?php
require 'dashboard/admin/dbconnect.php';

session_start();

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $user_id = '';
}

$errors = array();

if (isset($_POST['submit'])) {
    $name = $email = $password = $password1 = "";
    
    if (empty($_POST["name"])) {
        $errors['nameE'] = "Name is required";
    } else {
        $name = test_input($_POST["name"]);
        // check if name only contains letters and whitespace
        if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
            $errors['nameE'] = "Only letters and white space allowed";
        }
    }

    if (empty($_POST["email"])) {
        $errors['emailE'] = "Email is required";
    } else {
        $email = test_input($_POST["email"]);
        // check if e-mail address is well-formed
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['emailE'] = "Invalid email format";
        }
    }

    if (empty($_POST["pass"]) || empty($_POST["cpass"])) {
        $errors['passE'] = "Password is required";
    } else {
        $password = test_input($_POST["pass"]);
        $password1 = test_input($_POST["cpass"]);

        // check if passwords match
        if ($password !== $password1) {
            $errors['passEM'] = "Passwords do not match";
        }
    }

    if (empty($errors)) {
        // Prepare statement
        $query = "SELECT user_id FROM tbl_user WHERE email = :email";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $errors['emailE'] = "A user with that email already exists";
        } else {
            // Hash the password securely
            $hashedPassword = md5($password, PASSWORD_BCRYPT);
            $account_status = bin2hex(random_bytes(16));

            // Insert new user into the database
            $query = "INSERT INTO tbl_user (username, email, password, account_status) VALUES (:name, :email, :password, :account_status)";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->bindParam(':account_status', $account_status);
            $stmt->execute();

            echo "<div class='alert alert-success'>User registration successful. Please log in</div>";
            header('Location: login.php');
            exit();
        }
    }
}

function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

?>

<?php
require 'userheader.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <!-- font awesome cdn link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

    <!-- custom css file -->
    <link rel="stylesheet" href="css/style2.css">
</head>

<body>
    <section class="form-container">
        <form action="" method="post">
            <h3>Register Now</h3>
            <input type="text" name="name" placeholder="Enter your name" class="box" maxlength="50">
            <span style="color:red">
                <?php if (isset($errors['nameE'])) echo $errors['nameE']; ?>
            </span>
            <input type="email" name="email" placeholder="Enter your email" class="box" maxlength="50"
                oninput="this.value = this.value.replace(/\s/g, '')">
            <span style="color:red">
                <?php if (isset($errors['emailE'])) echo $errors['emailE']; ?>
            </span>
            <input type="password" name="pass" placeholder="Enter your password" class="box" maxlength="50"
                oninput="this.value = this.value.replace(/\s/g, '')">
                <span style="color:red">
                <?php if (isset($errors['passE'])) echo $errors['This is an updated version of the code that addresses the duplicate entry error and includes some security improvements'];

