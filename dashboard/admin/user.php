<?php
include_once('adminheader.php');
require_once('dbconnect.php');

if(isset($_SESSION['user_id'])){  // know more ...
    $user_id = $_SESSION['user_id'];
 }else{
    $user_id = '';
 };



if (isset($_GET['delete'])) { //why GET not POST?!!
    $delete_id = $_GET['delete'];
    echo $delete_id;
    $delete_users = $conn->prepare("DELETE FROM tbl_user WHERE user_id = ?");
    $delete_users->execute([$delete_id]);
    header('location:user.php');
}





// define variables and set to empty values
$name = $email = $password = $password1 = $role = "";
$errors = array();



if (isset($_POST['submitUser'])) {


    if (empty($_POST["name"])) {
        $errors['nameE'] = " Name is required";
    } else {
        $name = test_input($_POST["name"]);
        // check if name only contains letters and whitespace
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
    if (empty($_POST["role"])) {
        $errors['roleE'] = " Role is required";
    } else {
        $role = test_input($_POST["role"]);
    }
    // if (empty($_POST["account_status"])) {
    //     $errors['account_statusS'] = " acount status is required";
    // } else {
    //     $acount_status = test_input($_POST["account_status"]);
    // }



    if (empty($_POST["password"] || $_POST["password1"])) {
        $errors['passE'] =  " Password is required";
    } else {

        $password = test_input($_POST["password"]);
        $password1 = test_input($_POST["password1"]);

        // check if Passwords do  match
        if ($_POST["password"] != $_POST["password1"]) {
            $errors['passEM'] =  "Passwords do not match.";
        }
    }

    if (empty($errors)) {

        // Check if the email already exists
        $query = "SELECT user_id FROM tbl_user WHERE email = :email";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            // Email already exists, display an error message or take appropriate action
            echo "A user with that email already exists.";
        } else {
            // Perform the user insertion
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

            $query = "INSERT INTO tbl_user (username, email, password, role_id ) VALUES (:username, :email, :password, :role_id )";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':username', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->bindParam(':role_id', $role);
            // $stmt->bindParam(':account_status', $account_status);
            $stmt->execute();

            // Display success message or redirect to a success page
            echo "User registered successfully.";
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

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pharmacy-Stocks-Management-System</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="../asset/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../asset/css/adminlte.min.css">
    <link rel="stylesheet" href="../asset/css/style.css">

</head>

<body class="hold-transition sidebar-mini layout-fixed">

    <?php

    require('sidebar.php');
    ?>

    <div id="page-wrapper">
        <div id="page-inner">
            <div class="row ml-3">
                <div class="col-md-12">
                    <h2><i class="fa fa-users"></i> Users</h2>


                </div>
            </div>
            <!-- /. ROW  -->
            <hr />
            <div class="row ml-3">
                <div class="col-md-8">
                    <!-- Form Elements -->
                    <div class="panel panel-default ">
                        <div class="panel-heading">
                            <i class="fa fa-plus-circle"></i> Add New User
                        </div>
                        <div class="panel-body">
                            <div class="row ">
                                <div class="col-md-12">
                                    <form role="form" method="post">
                                        <div class="form-group">

                                        <!-- this is the form for adding user  -->
                                            <label>Name</label>
                                            <input type="text" name="name" value="<?php echo $name; ?>"
                                                placeholder="Please Enter your Name " class="form-control" />
                                            <span style="color:red">
                                                <?php
                                                if (isset($errors['nameE'])) echo  $errors['nameE']
                                                ?>
                                            </span>
                                        </div>
                                        <div class="form-group">
                                            <label>Email</label>
                                            <input type="email" name="email" class="form-control"
                                                value="<?php echo $email; ?>" placeholder="PLease Enter Eamil" />
                                            <span style="color:red">
                                                <?php
                                                if (isset($errors['emailE'])) echo  $errors['emailE']
                                                ?>
                                            </span>
                                        </div>
                                        <div class="form-group">
                                            <label>Password</label>
                                            <input type="password" name="password" class="form-control"
                                                placeholder="Please Enter password">
                                            <span style="color:red">
                                                <?php
                                                if (isset($errors['passE'])) echo  $errors['passE'];

                                                ?>
                                            </span>
                                        </div>
                                        <div class="form-group">
                                            <label>Confirm Password</label>
                                            <input type="password" name="password1" class="form-control"
                                                placeholder="Please Enter confirm password">
                                            <span style="color:red">
                                                <?php

                                                if (isset($errors['passE'])) echo  $errors['passE'];
                                                elseif (isset($errors['passEM'])) {
                                                    echo  $errors['passEM'];
                                                }
                                                ?>
                                            </span>
                                        </div>
                                        <div class="form-group">
                                            <label>User Type</label>
                                            <select name="role" class="form-control">
                                                <option value="" selected disabled>Select Role</option>
                                                <option value="1">Administrator</option>
                                                <option value="2">User</option>
                                            </select>
                                            <span style="color:red">
                                                <?php
                                                if (isset($errors['roleE'])) echo  $errors['roleE'];
                                                ?>
                                            </span>
                                        </div>
                                        <!-- <div class="form-group">
                                       <label>Account Status</label>
                                       <select name="account_status" class="form-control">
                                                <option value="" selected disabled>Select Role</option>
                                                <option value="1">active</option>
                                                <option value="0">non-active</option>
                                            </select>
                                           
                                    </div> -->
                                 </div>
                                        <div style="float:right;">
                                            <button name="submitUser" type="submit" class="btn btn-primary">Add
                                                User</button>
                                            <button type="reset" class="btn btn-danger">Cancel</button>
                                        </div>

                                </div>
                                </form>

                            </div>

                        </div>
                    </div>
                </div>

            </div>
            <hr />



            <div class="row ml-3 mr-3">
                <div class="col-md-12">
                    <!-- Advanced Tables -->
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <i class="fa fa-users"></i> Users
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                    <thead>
                                        <tr> <!-- this is the form for update and delete  -->
                                            <th>Id</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Password</th>
                                            <th>Role</th>
                                            <th>Account Status </th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- fetches from database -->
                                        <?php
                                        $select_account = $conn->prepare("SELECT * FROM tbl_user");
                                        $select_account->execute();
                                        if ($select_account->rowCount() > 0) {
                                            while ($fetch_accounts = $select_account->fetch(PDO::FETCH_ASSOC)) {
                                                
                                        ?>
                                        <tr class="odd gradeX">

                                            <td>
                                                <span><?= $fetch_accounts['user_id']; ?></span>
                                            </td>
                                            <td>
                                                <span><?= $fetch_accounts['username']; ?></span>
                                            </td>
                                            <td>
                                                <span><?= $fetch_accounts['email']; ?></span>

                                            </td>

                                            <td>
                                                <span><?= $fetch_accounts['password']; ?></span>

                                            </td>

                                            <td class="center">
                                                <span><?= $fetch_accounts['role_id']; ?></span>

                                            </td>
                                            <td>
                                <?php
                              if ($fetch_accounts['account_status'] == "1") {
                                 echo "<span class='btn bg-success'>Active</span>";
                              } elseif ($fetch_accounts['account_status'] == "0" ) {
                                 echo "<span class='btn btn-danger'>Non-Active</span>";
                              }
                              ?>
                            </td>


                                            <td> <!-- this is the form for update and delete  -->
                                                
                                                <a href="update_user.php?update=<?= $fetch_accounts['user_id']; ?>"
                                                    name="update" class='btn btn-success'>update</a>
                                                <a href="user.php?delete=<?= $fetch_accounts['user_id']; ?>"
                                                    class='btn btn-danger'
                                                    onclick="return confirm('delete this account?');">delete</a>

                                            </td>
                                        </tr>
                                        <?php
                                            }
                                        } else {
                                            echo '<p class="empty">no accounts available</p>';
                                        }

                                        ?>

                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                    <!--End Advanced Tables -->

                </div>
                <!-- /. ROW  -->
            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>
    </div>


    <!-- /. WRAPPER  -->
    <!-- SCRIPTS -AT THE BOTOM TO REDUCE THE LOAD TIME-->
    <!-- JQUERY SCRIPTS -->
    <script src="assets/js/jquery-1.10.2.js"></script>
    <!-- BOOTSTRAP SCRIPTS -->
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- METISMENU SCRIPTS -->
    <script src="assets/js/jquery.metisMenu.js"></script>
    <!-- MORRIS CHART SCRIPTS -->
    <script src="assets/js/morris/raphael-2.1.0.min.js"></script>
    <script src="assets/js/morris/morris.js"></script>
    <!-- CUSTOM SCRIPTS -->
    <script src="assets/js/custom.js"></script>

    <script src="../js/admin_script.js"></script>
</body>

</html>