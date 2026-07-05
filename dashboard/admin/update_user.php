<?php
include_once('adminheader.php');
require('dbconnect.php');




                        // define variables and set to empty values
                        $id = $name = $email = $role =$account_status = "";
                        $errors = array();
                        if (isset($_GET['update'])) {
                            $id = $_GET['update'];
                        }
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
                             $account_status = $_POST['account_status'];
                            // if (empty($_POST["account_status"])) {
                            //     $errors['account_statusS'] = " acount status is required";
                            // } else {
                            //     $acount_status = test_input($_POST["account_status"]);
                            // }
                            




                            if (empty($errors)) {



                                // start prepare after all checks
                                $query = "SELECT tbl_user.*, tbl_role.name AS role_type 
                                FROM tbl_user 
                                INNER JOIN tbl_role ON tbl_user.role_id=:role_id = tbl_role.id";
                                $stm = $conn->prepare($query);
                                $stm->execute(array("role_id" => $id));
                                $stm->execute();




                                    $query = " UPDATE tbl_user set username=? , email=?,role_id =? ,account_status=? where user_id=?";

                                    $stm = $conn->prepare($query);
                                    $stm->execute(array($name, $email, $role,$account_status ,$id));



                                    $select_user = $conn->prepare("SELECT * FROM tbl_user WHERE user_id = ? ");
                                    $select_user->execute([$id]);
                                    $row = $select_user->fetch(PDO::FETCH_ASSOC);


                                    if ($select_user->rowCount() > 0) {
                                        $_SESSION['user_id'] = $row['user_id'];
                                        header('location:user.php');
                                    } else {
                                        $errorInfo = $conn->errorInfo();
                                        echo "Error: " . $errorInfo[2];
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
                        
<body class="hold-transition sidebar-mini layout-fixed">
<?php 

require('sidebar.php');
    ?>
<!-- /. NAV SIDE  -->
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
                            <i class="fa fa-plus-circle"></i> Update User
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="modal fade" id="successModal" tabindex="-1" role="dialog"
                                    aria-labellecony="successModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="successModalLabel">Success</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                New user and role have been added.
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <form role="form" method="post">
                                        <?php
                                        $select_user = $conn->prepare("SELECT * FROM tbl_user WHERE user_id = ?");
                                        $select_user->execute([$id]);
                                        $fetch_user = $select_user->fetch(PDO::FETCH_ASSOC); ?>

                                        <div class="form-group">
                                            <label>Name</label>
                                            <input type="text" name="name" value="<?= $fetch_user['username']; ?>"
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
                                                value="<?= $fetch_user['email']; ?>" placeholder="PLease Enter Eamil" />
                                            <span style="color:red">
                                                <?php
                                                
                                                if (isset($errors['emailE'])) echo  $errors['emailE']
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
                                        
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Account Status</label>
                                            <select name="account_status" class="form-control">
                                            <option value="" selected disabled>Select Role</option>
                                                <option value="1">active</option>
                                                <option value="0">non-active</option>
                                            </select>
                                        </div>
                                    </div>
                                        <div style="float:right;">
                                            <button name="submitUser" type="submit" class="btn btn-primary">save</button>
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
    <!-- jQuery 3 -->
    <!-- <script src=""></script> -->

</body>

</html>