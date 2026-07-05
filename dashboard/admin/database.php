<?php
require_once('adminheader.php');
require_once('sidebar.php');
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

   <!-- Main content -->
   <section class="content">
      <div class="container-fluid">
         <div class="card card-info">
            <div class="card-header">
               <h3 class="card-title">Database Information</h3>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form method="post">
               <div class="card-body">
                  <div class="row">
                     <div class="col-md-12">
                        <div class="card-header">
                           <span class="fa fa-user"> Database Information</span>
                        </div>
                        <div class="row">
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label for="exampleInputEmail1">Backup Name</label>
                                 <input type="email" class="form-control" placeholder="backup name">
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label for="exampleInputEmail1">Backup Date</label>
                                 <input type="date" class="form-control">
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>

               </div>
               <!-- /.card-body -->

               <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Backup</button>
               </div>
            </form>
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
</body>

</html>