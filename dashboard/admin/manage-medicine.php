<?php
require_once('adminheader.php');
require_once('sidebar.php');
require('dbconnect.php');
if (isset($_GET['delete'])) {
   $medicineId = $_GET['delete'];

   // Perform the deletion logic here
   $deleteQuery = $conn->prepare("DELETE FROM tbl_medicine WHERE medicine_id = :id");
   $deleteQuery->bindParam(':id', $medicineId);
   $deleteQuery->execute();

   // Redirect back to the manage-medicine.php page after deletion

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
                           <th>Batch No.</th>
                           <th>Medicine Name</th>
                           <th>Price</th>
                           <th>Quantity</th>
                           <th>Specification</th>
                           <th>Expiry Date</th>
                           <th>Image </th>
                           <th>Category_id</th>
                           <th>Retail Price</th>
                           <th>Action</th>
                        </tr>
                     </thead>
                     <tbody>
                     <?php
                  $select_medicine = $conn->prepare("SELECT * FROM tbl_medicine");
                  $select_medicine->execute();
                  if ($select_medicine->rowCount() > 0) {
                     while ($fetch_medicine = $select_medicine->fetch(PDO::FETCH_ASSOC)) {
                  ?>
                        <tr>

                            <td>
                                <span><?= $fetch_medicine['batch_no']; ?></span>
                            </td>
                            <td>
                                <span><?= $fetch_medicine['name']; ?></span>
                            </td>
                            <td>
                            <span><?= $fetch_medicine['price']; ?></span>
                           </td>
                           <td>
                              <span><?= $fetch_medicine['quantity_on_hand']; ?></span>
                            </td>
                            <td>
                                <span><?= $fetch_medicine['specification']; ?></span>
                            </td>
                            <td>
                                <span><?= $fetch_medicine['expiry_date']; ?></span>
                            </td>
                            <td>
                                <span><img width="50" hei src="../../<?= $fetch_medicine['image']; ?>" alt=""></span>
                            </td>
                            
                            <td>
                                <span><?= $fetch_medicine['category_id']; ?></span>
                            </td>
                            <td>
                                <span><?= $fetch_medicine['retail_price']; ?></span>
                            </td>
                            <td class="text-right">
                                <a href="medicine_update.php?update=<?= $fetch_medicine['medicine_id']; ?>"
                                    name="update" class='btn btn-success'>update</a>
                                    <a href="manage-medicine.php?delete=<?= $fetch_medicine['medicine_id']; ?>"
                                    name="delete" class="btn btn-danger" onclick="return confirmDelete();">delete</a>
                                    <!-- <a href="manage-medicine.php?delete=<?= $fetch_medicine['medicine_id']; ?>"
                                    class="btn btn-danger" onclick="return confirmDelete();">delete</a> -->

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
      <script>
    function confirmDelete() {
      return confirm("Delete this medicine?");
    }
  </script>
   <!-- /.container-fluid -->
   </section>
   <!-- /.content -->
   </div>
   <!-- /.content-wrapper -->
   </div>
   <!-- ./wrapper -->
   <!-- <div id="delete" class="modal animated rubberBand delete-modal" role="dialog">
      <div class="modal-dialog modal-dialog-centered">
         <div class="modal-content">
            <div class="modal-body text-center">
               <img src="../asset/img/sent.png" alt="" width="50" height="46">
               <h3>Are you sure want to delete this Medicine?</h3>
               <div class="m-t-20"> <a href="#" class="btn btn-white" data-dismiss="modal">Close</a>
                  <button type="submit" class="btn btn-danger">Delete</button>
               </div>
            </div>
         </div>
      </div>
   </div> -->
   <!-- jQuery -->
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