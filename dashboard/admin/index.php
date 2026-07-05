<?php
require_once('adminheader.php');
require_once('sidebar.php');
// require('dbconnect.php');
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
  <!-- /.content-header -->
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <!-- <?php
              $count_user = $conn->prepare("SELECT count(*) AS NUM FROM tbl_user");
              $count_user->execute();
              $fetch_user =  $count_user->fetch(PDO::FETCH_ASSOC);
              $count_medcin = $conn->prepare("SELECT count(*) AS NUM FROM tbl_medicine");
              $count_medcin->execute();
              $fetch_medcin = $count_medcin->fetch(PDO::FETCH_ASSOC);
              $count_rquest = $conn->prepare("SELECT count(*)  AS NUM FROM tbl_request ");
              $count_rquest->execute();
              $fetch_request = $count_rquest->fetch(PDO::FETCH_ASSOC);
              $count_supplier = $conn->prepare("SELECT count(*)  AS NUM FROM tbl_supplier");
              $count_supplier->execute();
              $fetch_supplier =  $count_supplier->fetch(PDO::FETCH_ASSOC);
              ?> -->
              
        <div class="col-12 col-sm-6 col-md-4">
          <a href="manage-medicine.php">
            <div class="info-box">
              <span class="info-box-icon bg-info elevation-1"><i class="fas fa-pills"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Medicines</span>
                <span class="info-box-number">
                  <?= $fetch_medcin['NUM'] ?>
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
          </a>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div class="col-12 col-sm-6 col-md-4">
          <a href="supplier.php">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-truck"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Suppliers</span>
                <span class="info-box-number">
                  <?= $fetch_supplier['NUM'] ?>
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
          </a>
          <!-- /.info-box -->
        </div>
        <div class="col-12 col-sm-6 col-md-4">
          <a href="user.php">
            <div class="info-box text">
              <span class="info-box-icon bg-danger elevation-1"><i class="fa fa-users"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Users</span>
                <span class="info-box-number">
                  <?= $fetch_user['NUM'] ?>
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
          </a>
          <!-- /.info-box -->
        </div>

        <!-- /.col -->

        <!-- fix for small devices only -->
        <div class="clearfix hidden-md-up"></div>

        <div class="col-12 col-sm-6 col-md-4">
          <a href="manage-request.php">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-success elevation-1"><i class="fas fa-shopping-cart"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Requests</span>
                <span class="info-box-number">
                  <?= $fetch_request['NUM'] ?>
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>
        </a>
      </div>
      <!-- ./wrapper -->

    </div>
    <!-- /.row -->
    <!-- /.row (main row) -->
    </div>
    <!-- /.container-fluid -->
  </section>
  <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  </div>


  <!-- jQuery -->

</body>

</html>