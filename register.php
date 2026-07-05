<?php


require_once 'dashboard/admin/dbconnect.php';





if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

if (isset($_POST['submit'])) {


    $name = $email = $password = $password1 = "";
    $errors = array();





    if (empty($_POST["name"])) {
        $errors['nameE'] = " Name is required";
    } else {
        $name = test_input($_POST["name"]);
        // check if name only contains letters and whitespace without numbers
        if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
            $errors['nameE'] = "Only letters and white space allowed";
        }
    }

    if (empty($_POST["email"])) {
        $errors['emailE'] = " Email is required";
    } else {
        $email = test_input($_POST["email"]);
        // check if e-mail address is well-formed
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['emailE'] = "Invalid email format";
        }
    }

    if (empty($_POST["pass"] || $_POST["cpass"])) {
        $errors['passE'] =  " Password is required";
    } else {

        $password = test_input($_POST["pass"]);
        $password1 = test_input($_POST["cpass"]);

        // check if Passwords do  match
        if ($_POST["pass"] != $_POST["cpass"]) {
            $errors['passEM'] =  "Passwords do not match.";
        }
    }

    if (empty($errors)) {


        // start prepare after all checks

        $query = "SELECT user_id FROM tbl_user WHERE email = :email";
        $stmt = $conn->prepare($query); 
        $stmt->bindParam(':email', $email); // search about it
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $errors['emailE'] =  "A user with that email already exists."; //search
        } else {
            // $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            // $account_status = bin2hex(random_bytes(16));

            $query = "INSERT INTO tbl_user (username, email, password) VALUES (:name, :email, :password)";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashedPassword);
            // $stmt->bindParam(':account_status', $account_status);
            $stmt->execute();

            echo "<div class='alert alert-success'> User registration successful. Please log in</div>";

            header('Location: login.php');
            exit () ;
        }
    }
}

function test_input($data)
{
    $data = trim($data);  // remove spaces from beganing
    $data = stripslashes($data); // remove slashes from string
    $data = htmlspecialchars($data);//we have to search about it
    return $data;
}

?>

<?php
require_once 'userheader.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register</title>


    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="css/style2.css">

</head>

<body>

    <!-- header section starts  -->

    <!-- header section ends -->

    <section class="form-container">

        <form action="" method="post">
            <h3>register now</h3>
            <input type="text" name="name" placeholder="enter your name" class="box" maxlength="50">
            <span style="color:red">
                <?php
                if (isset($errors['nameE'])) echo  $errors['nameE']
                ?>
            </span>
            <input type="email" name="email" placeholder="enter your email" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
            <span style="color:red">
                <?php
                if (isset($errors['emailE'])) echo  $errors['emailE'];

                ?>
            </span>
            <input type="password" name="pass" placeholder="enter your password" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
            <span style="color:red">
                <?php
                if (isset($errors['passE'])) echo  $errors['passE'];

                ?>
            </span>
            <input type="password" name="cpass" placeholder="confirm your password" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
            <span style="color:red">
                <?php
                if (isset($errors['passE'])) echo  $errors['passE'];
                elseif (isset($errors['passEM'])) {
                    echo  $errors['passEM'];
                }
                ?>
            </span>
            <input type="submit" value="register now" name="submit" class="btn">
            <p>already have an account? <a href="login.php">login now</a></p>
        </form>

    </section>

    <!-- custom js file link  -->
    <script src="js/script.js"></script>

</body>

</html>