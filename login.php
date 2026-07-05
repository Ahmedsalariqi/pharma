<?php

require_once 'dashboard/admin/dbconnect.php';

session_start();
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $user_id = '';
}

if (isset($_POST['submit'])) {

    $errors = array();

    if (empty($_POST["email"])) {
        $errors['emailE'] = " Email is required";
    } else {
        $email = test_input($_POST["email"]);
        // check if e-mail address is well-formed
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['emailE'] = "Invalid email format";
        }
    }

    if (empty($_POST["pass"])) {
        $errors['passE'] =  " Password is required";
    } else {

        $password = test_input($_POST["pass"]);
    }







    if (empty($errors)) {

        $query = "SELECT * FROM tbl_user WHERE email = :email  ";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {  // search about 
            $user = $stmt->fetch(PDO::FETCH_ASSOC);;
// just be sure of "password_verify" what is work specficly
// either ecncrpt or decrept


            if (password_verify($password, $user['password']) and $user['role_id'] == 1 and $user['account_status'] == 1) {
                $_SESSION['id'] = $user['user_id'];
                

                header('location:dashboard/admin/index.php');


            } else if (password_verify($password, $user['password']) and $user['role_id'] == 2 and $user['account_status'] == 1) {
                $_SESSION['id'] = $user['user_id'];
                

                header('location:index.php');

                exit();
            }
         else {

            if (! $user['account_status'] == 1){
                $errors['activeE'] =   "Account is not active.";
            }
            else{
                $errors['emailEI'] =  "Invalid email .";
                $errors['passEI'] =   "Invalid password.";
            }

        }
    } else{
        $errors['emailEI'] =  "Invalid email .";
      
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

<?php require 'userheader.php'; ?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="css/style2.css">



</head>

<body>

    <!-- header section starts  -->



    <!-- header section ends -->

    <section class="form-container  ">

        <form method="post">
            <h3>login now</h3>
            <span style="color:red">
                <?php
                if (isset($errors['activeE'])) echo  $errors['activeE'];

                ?>
            </span>
            <input type="email" name="email" placeholder="enter your email" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
            <span style="color:red">
                <?php
                if (isset($errors['emailE'])) echo  $errors['emailE'];
                elseif (isset($errors['emailEI'])) {
                    echo  $errors['emailEI'];
                }
                ?>
            </span>
            <input type="password" name="pass" placeholder="enter your password" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
            <span style="color:red">
                <?php
                if (isset($errors['passE'])) echo  $errors['passE'];
                elseif (isset($errors['passEI'])) {
                    echo  $errors['passEI'];
                }

                ?>
            </span>
            <input type="submit" value="login now" name="submit" class="btn">

            <p>don't have an account? <a href="register.php">register now</a></p>
        </form>


        <!-- <form>
            <div class="form-group row">
                <label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>
                <div class="col-sm-10">
                    <input type="email" class="form-control" id="inputEmail3">
                </div>
            </div>
            <div class="form-group row">
                <label for="inputPassword3" class="col-sm-2 col-form-label">Password</label>
                <div class="col-sm-10">
                    <input type="password" class="form-control" id="inputPassword3">
                </div>
            </div>

            <div class="col-sm-2">Checkbox</div>
            <div class="col-sm-10">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="gridCheck1">
                    <label class="form-check-label" for="gridCheck1">
                        Example checkbox
                    </label>
                </div>
            </div>
            </div>
            <div class="form-group row">
                <div class="col-sm-10">
                    <button type="submit" class="btn btn-primary">Sign in</button>
                </div>
            </div>
        </form> -->

    </section>



    <!-- custom js file link  -->
    <script src="js/script.js"></script>

</body>

</html>