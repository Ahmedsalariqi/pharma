<?php
require('adminheader.php');
require('dbconnect.php');
if (isset($_GET['update'])) {
   $user_id = $_GET['update'];
}

if (isset($_POST['submit'])) {
   $update_id = $_POST['submit'];
   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $description = $_POST['description'];
   $description = filter_var($description, FILTER_SANITIZE_STRING);
   $status = $_POST['status'];
   $updated_by = $_SESSION['id'];





   if (empty($name)) {
      $message[] = 'name must not be empty!';
   } else {
      echo "$update_id";
      $update_supplier = $conn->prepare("UPDATE tbl_supplier SET  supplier_name= ?, 	description = ?
        , status = ?,updated_by = ?	 ,last_modified_date = CURRENT_TIMESTAMP() WHERE supplier_id = ?");
      $update_supplier->execute([$name, $description, $status, $updated_by, $update_id]);

      $select_supplier = $conn->prepare("SELECT * FROM tbl_supplier WHERE supplier_name = ?");
      $select_supplier->execute([$name]);
      $row = $select_supplier->fetch(PDO::FETCH_ASSOC);
      if ($select_supplier->rowCount() > 0) {

         header('location:supplier.php');
      }
   }
}



?>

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
                                <?php
                        $select_supplier = $conn->prepare("SELECT * FROM tbl_supplier WHERE supplier_id = ?");
                        $select_supplier->execute([$user_id]);
                        $fetch_supplier = $select_supplier->fetch(PDO::FETCH_ASSOC);
                        ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Supplier Name</label>
                                            <input type="text" name="name" class="form-control" placeholder=""
                                                value="<?= $fetch_supplier['supplier_name']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Description</label>
                                            <textarea name="description"
                                                class="form-control"><?= $fetch_supplier['description']; ?></textarea>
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
                                        <button type="submit" name="submit"
                                            value="<?= $fetch_supplier['supplier_id']; ?>"
                                            class="btn btn-primary">Save</button>
                                    </div>
                </form>
            </div>
            <!-- jQuery -->
            <script src="../asset/js/bootstrap.bundle.min.js"></script>
            <!-- DataTables  & Plugins -->
            <script src="../asset/tables/datatables/jquery.dataTables.min.js"></script>
            <script src="../asset/tables/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
            <script src="../asset/tables/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
            <script src="../asset/tables/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
            <!-- <script>
      $(function () {
         $("#example1").DataTable();
      });
   </script> -->
</body>

</html>