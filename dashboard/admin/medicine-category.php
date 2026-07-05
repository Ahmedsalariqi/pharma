<?php
require('dbconnect.php');
require('adminheader.php');

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_category = $conn->prepare("DELETE FROM tbl_medicine_category WHERE category_id = ?");
   $delete_category->execute([$delete_id]);
   header('location:medicine-category.php');
}

 

if(isset($_POST['submit'])){

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);

   $select_category = $conn->prepare("SELECT * FROM tbl_medicine_category WHERE category_name = ? ");
   $select_category->execute([$name]);
   $row = $select_category->fetch(PDO::FETCH_ASSOC);

   if($select_category->rowCount() > 0){
      $message[] = 'category already exists!';
      
   }else{
      if(empty($name)){
         $message[] = 'name must not be empty !';
      }
      else{
         $created_by =$_SESSION['id'];
         $insert_category = $conn->prepare("INSERT INTO tbl_medicine_category (category_name,created_by) VALUES(?,?)");
         $insert_category->execute([$name,$created_by]);
         $select_category = $conn->prepare("SELECT * FROM tbl_medicine_category WHERE category_name = ?");
         $select_category->execute([$name]);
         $row = $select_category->fetch(PDO::FETCH_ASSOC);
         if($select_category->rowCount() > 0){

             header('location:medicine-category.php');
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
      <link rel="stylesheet" href="../asset/css/animate.min.css">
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
                     <h3 class="card-title"><center>Medicine Category Information</center></h3>
                  </div>
                  <!-- /.card-header -->
                  <!-- form start -->
                  <form method="post">
                     <div class="card-body">
                        <div class="row">
                           <div class="col-md-3">
                              <div class="card-header">
                                 <span class="fa fa-pills"> Medicine Category Information</span>
                              </div>
                              <div class="row">
                                 <div class="col-md-12">
                                    <div class="form-group">
                                       <label>Category Name</label>
                                       <input type="text" name="name" class="form-control" placeholder="category name">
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
                           <th>Category Name</th>
                           <th>Date Created</th>
                           <th>Created By</th>
                           <th>Action</th>
                        </tr>
                     </thead>

                     <tbody>
                     <?php
                                                $select_category = $conn->prepare("SELECT * FROM tbl_medicine_category");
                                                $select_category->execute();
                                                if($select_category->rowCount() > 0)
                                                {
                                                    while($fetch_category = $select_category->fetch(PDO::FETCH_ASSOC))
                                                            {  
                                            ?>
         
                        <tr>
                        <td>
                           <span><?= $fetch_category['category_name']; ?></span>
                           </td>
                           <td>
                           <span><?=$fetch_category['created_date']; ?></span>
                           </td>
                           <td>
                           <span><?= $fetch_category['created_by']; ?></span>
                         </td>
                           <td class="text-right">
                              <a href="medicine-category.php?delete=<?= $fetch_category['category_id']; ?>"
                                                class='btn btn-danger'onclick="return confirm('delete this category?');">delete</a>

                           </td>
                        </tr>
                        <?php
                                            } 
                                        }

                                        else
                                            {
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
   <div id="delete" class="modal animated rubberBand delete-modal" role="dialog">
      <div class="modal-dialog modal-dialog-centered">
         <div class="modal-content">
            <div class="modal-body text-center">
               <img src="../asset/img/sent.png" alt="" width="50" height="46">
               <h3>Are you sure want to delete this Category?</h3>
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