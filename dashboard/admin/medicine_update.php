<?php
require('adminheader.php');
require('dbconnect.php');
if (isset($_GET['update'])) {
   $medicine_id = $_GET['update'];
}

if (isset($_POST['submit'])) {
    $batch = $_POST['batch_no'];
    $batch= filter_var($batch, FILTER_SANITIZE_STRING);
    $name = $_POST['name'];
    $name = filter_var($name, FILTER_SANITIZE_STRING);
    $spec= $_POST['specification'];
    $sepc= filter_var($spec, FILTER_SANITIZE_STRING);
   $updated_by = $_SESSION['medicine_id'];
   $rtprice = $_POST['retail_price'];
   $rtprice = filter_var($rtprice, FILTER_SANITIZE_STRING);
   $price = $_POST['price'];
   $price = filter_var($price, FILTER_SANITIZE_STRING);
   $date = $_POST['expiry_date'];
   $date = filter_var($date, FILTER_SANITIZE_STRING);
   $cat = $_POST['category_id'];
   $cat = filter_var($cat, FILTER_SANITIZE_STRING);
   $qt = $_POST['quantity_on_hand'];
   $qt = filter_var($qt, FILTER_SANITIZE_STRING);
  




   if (empty($name)) {
      $message[] = 'name must not be empty!';
   } else {
      echo "$update_id";
      $update_medicine = $conn->prepare("UPDATE tbl_medicine SET   name= ?, 	specification = ?
        , batch_no = ?,price = ? ,quantity_on_hand = ?, category_id = ? , expiry_date = ? , retail_price = ?  WHERE medicine_id = ?");
      $update_medicine->execute([$name,$spec, $batch ,$price,$qt ,$cat, $date , $rtprice, $medicine_id]);

      $select_medicine = $conn->prepare("SELECT * FROM tbl_medicine WHERE name = ?");
      $select_medicine->execute([$name]);
      $row = $select_medicine->fetch(PDO::FETCH_ASSOC);
      if ($select_medicine->rowCount() > 0) {

         header('location:manage-medicine.php');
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
                        <center>Medicine Information</center>
                    </h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form method="post">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card-header">
                                    <span class="fa fa-truck"> Medicine Information</span>
                                </div>
                                <?php
                        $select_medicine = $conn->prepare("SELECT * FROM tbl_medicine WHERE medicine_id = ?");
                        $select_medicine->execute([$medicine_id]);
                        $fetch_medicine = $select_medicine->fetch(PDO::FETCH_ASSOC);
                        ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Medicine Name</label>
                                            <input type="text" name="name" class="form-control" placeholder=""
                                                value="<?= $fetch_medicine['name']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Specification</label>
                                            <textarea name="specification"
                                                class="form-control"><?= $fetch_medicine['specification']; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>batch no</label>
                                            <input type="text" name="batch_no" class="form-control" placeholder=""
                                                value="<?= $fetch_medicine['batch_no']; ?>">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Price</label>
                                            <input type="text" name="price" class="form-control" placeholder=""
                                                value="<?= $fetch_medicine['price']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Quantity</label>
                                            <input type="text" name="quantity_on_hand" class="form-control" placeholder=""
                                                value="<?= $fetch_medicine['quantity_on_hand']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Expiry Date</label>
                                            <input type="text" name="expiry_date" class="form-control" placeholder=""
                                                value="<?= $fetch_medicine['expiry_date']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Category id</label>
                                            <input type="text" name="category_id" class="form-control" placeholder=""
                                                value="<?= $fetch_medicine['category_id']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Retail Price</label>
                                            <input type="text" name="retail_price" class="form-control" placeholder=""
                                                value="<?= $fetch_medicine['retail_price']; ?>">
                                        </div>
                                    </div>
                                    
                                    <div class="card-footer">
                                    <button type="submit" name="submit" class="btn btn-primary">Save</button>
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