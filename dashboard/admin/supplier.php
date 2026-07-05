<?php
require('adminheader.php');
require('dbconnect.php');


if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};
// $admin_id = $_SESSION['admin_id'];

// if(!isset($admin_id)){
//    header('location:admin_login.php');
// }

if (isset($_GET['delete'])) {
   $delete_id = $_GET['delete'];
   $delete_supplier = $conn->prepare("DELETE FROM tbl_supplier WHERE supplier_id = ?");
   $delete_supplier->execute([$delete_id]);
   header('location:supplier.php');
}



if (isset($_POST['submit'])) {

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $description = $_POST['description'];
   $description = filter_var($description, FILTER_SANITIZE_STRING);
   $created_by = $_SESSION['id'];

   $select_supplier = $conn->prepare("SELECT * FROM tbl_supplier WHERE supplier_name = ? ");
   $select_supplier->execute([$name]);
   $select_supplier->fetch(PDO::FETCH_ASSOC);

   if ($select_supplier->rowCount() > 0) {
      $message[] = 'supplier already exists!';
   } else {
      if (empty($name)) {
         $message['error'] = 'must not be empty!';
      } else {
         $insert_supplier = $conn->prepare("INSERT INTO tbl_supplier(supplier_name, description,created_by) VALUES(?,?,?)");
         $insert_supplier->execute([$name, $description, $created_by]);
         $select_supplier = $conn->prepare("SELECT * FROM tbl_supplier WHERE supplier_name = ? ");
         $select_supplier->execute([$name]);
         $row = $select_supplier->fetch(PDO::FETCH_ASSOC);
         if ($select_supplier->rowCount() > 0) {

            header('location:supplier.php');
         }
      }
   }
}

?>
<!-- <!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Pharmacy-Stocks-Management-System</title>
    
      <link rel="stylesheet" href="../asset/fontawesome/css/all.min.css">
      <link rel="stylesheet" href="../asset/css/adminlte.min.css">
      <link rel="stylesheet" href="../asset/css/style.css">

   </head> -->

<body class="hold-transition sidebar-mini layout-fixed">
    <?php

   require('sidebar.php');
   ?>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">
                        <center>Supplier Information</center>
                    </h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form method="post">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card-header">
                                    <span class="fa fa-truck"> Supplier Information</span>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Supplier Name</label>
                                            <input type="text" name="name" class="form-control"
                                                placeholder="supplier name">
                                                <span style="color:red">
                                       <?php
                                     if (isset($message['error'])) echo  $message['error'];
                                     ?>
                                        </span>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Description</label>
                                            <textarea name="description" class="form-control"
                                                placeholder="Description"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                    <div class="form-group">
                                       <label>Status</label>
                                       <select name="status" class="form-control">
                                                <option value="1">active</option>
                                                <option value="0">non-active</option>
                                            </select>
                       
                                    </div>
                                 </div>


                                    <div class="card-footer">
                                        <button type="submit" name="submit" class="btn btn-primary">Save</button>
                                    </div>
                </form>
            </div>

            <div class="col-md-9" style="border-left: 1px solid #ddd;">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Supplier Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Date Created</th>
                            <th>Created By</th>
                            <th> Updated By</th>
                            <th> Last Modified Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                  $select_supplier = $conn->prepare("SELECT * FROM tbl_supplier");
                  $select_supplier->execute();
                  if ($select_supplier->rowCount() > 0) {
                     while ($fetch_supplier = $select_supplier->fetch(PDO::FETCH_ASSOC)) {
                  ?>
                        <tr>

                            <td>
                                <span><?= $fetch_supplier['supplier_name']; ?></span>
                            </td>
                            <td>
                                <span><?= $fetch_supplier['description']; ?></span>
                            </td>
                            <td>
                                <?php
                              if ($fetch_supplier['status'] == "1") {
                                 echo "<span class='btn bg-success'>Active</span>";
                              } elseif ($fetch_supplier['status'] == "0" ) {
                                 echo "<span class='btn btn-danger'>Non-Active</span>";
                              }
                              ?>
                            </td>
                            <td>
                                <span><?= $fetch_supplier['created_date']; ?></span>
                            </td>
                            <td>
                                <span><?= $fetch_supplier['created_by']; ?></span>
                            </td>
                            <td>
                                <span><?= $fetch_supplier['updated_by']; ?></span>
                            </td>
                            <td>
                                <span><?= $fetch_supplier['last_modified_date']; ?></span>
                            </td>
                            <td class="text-right">
                                <a href="supplier_update.php?update=<?= $fetch_supplier['supplier_id']; ?>"
                                    name="update" class='btn btn-success'>update</a>
                                <a href="supplier.php?delete=<?= $fetch_supplier['supplier_id']; ?>"
                                    class='btn btn-danger' onclick="return confirm('delete this supplier?');">delete</a>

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

        </div>
        <!-- /.card-body -->
        </div>
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    </div>
    <!-- ./wrapper -->

    <!-- jQuery -->
    <script src="../asset/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables  & Plugins -->
    <script src="../asset/tables/datatables/jquery.dataTables.min.js"></script>
    <script src="../asset/tables/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="../asset/tables/datatables-responsive/js/responsive.bootstrap4.min.js"></script>s
    <script src="../asset/tables/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script>
    $(function() {
        $("#example1").DataTable();
    });
    </script>
</body>

</html>