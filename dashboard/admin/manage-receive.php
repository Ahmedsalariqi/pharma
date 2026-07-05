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
                     <h3 class="card-title"><center>Medicines Information</center></h3>
                  </div>
                  <!-- /.card-header -->

               <div class="col-md-12">
                  <table id="example1" class="table table-bordered table-striped">
                     <thead>
                        <tr>
                           <th>Receiving info</th>
                           <th>Price</th>
                           <th>Quantity</th>
                           <th>Amount</th>
                           <th>Date Received</th>
                           <th>Processed By</th>
                           <th>Action</th>
                        </tr>
                     </thead>
                     <tbody>
                        <tr>
                           <td>
                              <p class="info">Batch No.: <b>BTCH-123</b></p>
                              <p class="info"><small>Ref No.: <b>REF-123</b></small></p>
                              <p class="info"><small>Supplier: <b>Supplier 1</b></small></p>
                              <p class="info"><small>Medicine: <b>Neozep</b></small></p>
                              <p class="info"><small>Remarks: <b>Remarks</b></small></p>
                           </td>
                           <td>12.00</td>
                           <td class="text-success"><b>100</b></td>
                           <td>112.00</td>
                           <td>06-10-2021</td>
                           <td>John Doe</td>
                           <td class="text-right">
                              <a class="btn btn-sm btn-success" href="#"><i class="fa fa-pen"></i></a>
                              <a class="btn btn-sm btn-danger" href="#" data-toggle="modal" data-target="#delete"><i
                                    class="fa fa-trash"></i></a>
                           </td>
                        </tr>
                        <tr>
                           <td>
                              <p class="info">Batch No.: <b>BTCH-456</b></p>
                              <p class="info"><small>Ref No.: <b>REF-123</b></small></p>
                              <p class="info"><small>Supplier: <b>Supplier 1</b></small></p>
                              <p class="info"><small>Medicine: <b>Neozep</b></small></p>
                              <p class="info"><small>Remarks: <b>Remarks</b></small></p>
                           </td>
                           <td>12.00</td>
                           <td class="text-danger"><b>0</b></td>
                           <td>112.00</td>
                           <td>06-10-2021</td>
                           <td>John Doe</td>
                           <td class="text-right">
                              <a class="btn btn-sm btn-success" href="#"><i class="fa fa-pen"></i></a>
                              <a class="btn btn-sm btn-danger" href="#" data-toggle="modal" data-target="#delete"><i
                                    class="fa fa-trash"></i></a>
                           </td>
                        </tr>
                        </tbody>
                  </table>
               </div>
            </div>
      </div>

   <!-- /.container-fluid -->
   </section>
   <!-- /.content -->
   </div>
   <!-- /.content-wrapper -->
   </div>
   <!-- ./wrapper -->
   <div id="delete" class="modal animated rubberBand delete-modal" role="dialog">
      <div class="modal-dialog modal-dialog-centered">
         <div class="modal-content">
            <div class="modal-body text-center">
               <img src="../asset/img/sent.png" alt="" width="50" height="46">
               <h3>Are you sure want to delete this Received Record?</h3>
               <div class="m-t-20"> <a href="#" class="btn btn-white" data-dismiss="modal">Close</a>
                  <button type="submit" class="btn btn-danger">Delete</button>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- jQuery -->
  
   <script src="../asset/js/bootstrap.bundle.min.js"></script>
 
   <!-- DataTables  & Plugins -->
   <script src="../asset/tables/datatables/jquery.dataTables.min.js"></script>
   <script src="../asset/tables/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
   <script src="../asset/tables/datatables-responsive/js/responsive.bootstrap4.min.js"></script>s
   <script src="../asset/tables/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
   <script>
      $(function () {
         $("#example1").DataTable();
      });
   </script>
</body>

</html>