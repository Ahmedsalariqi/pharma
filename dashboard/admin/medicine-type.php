<?php
require_once('adminheader.php');
require('dbconnect.php');
// $temp =$_SESSION['id'];
// echo"<h1>$temp</h1>";
if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_type = $conn->prepare("DELETE FROM tbl_medicine_type WHERE type_id = ?");
   $delete_type->execute([$delete_id]);
   header('location:medicine-type.php');
}

 

if(isset($_POST['submit'])){

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);

   $select_type = $conn->prepare("SELECT * FROM tbl_medicine_type WHERE type_name = ? ");
   $select_type->execute([$name]);
   $row = $select_type->fetch(PDO::FETCH_ASSOC);

   if($select_type->rowCount() > 0){
      $message[] = 'type already exists!';
      
   }else{
      if(empty($name)){
         $message[] = 'name must not be empty !';
      }
      else{
         $created_by=$_SESSION['id'];
         $insert_type = $conn->prepare("INSERT INTO tbl_medicine_type (type_name,created_by) VALUES(?,?)");
         $insert_type->execute([$name,$created_by]);
         $select_type = $conn->prepare("SELECT * FROM tbl_medicine_type WHERE type_name = ?");
         $select_type->execute([$name]);
         $row = $select_type->fetch(PDO::FETCH_ASSOC);
         if($select_type->rowCount() > 0){

             header('location:medicine-type.php');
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
 
require_once('sidebar.php');
?>        <!-- Main content -->
         <section class="content">
            <div class="container-fluid">
               <div class="card card-info">
                  <div class="card-header">
                     <h3 class="card-title"><center>Medicine Type Information</center></h3>
                  </div>
                  <!-- /.card-header -->
                  <!-- form start -->
                  <form method="post">
                     <div class="card-body">
                        <div class="row">
                           <div class="col-md-3">
                              <div class="card-header">
                                 <span class="fa fa-pills"> Medicine Type Information</span>
                              </div>
                              <div class="row">
                                 <div class="col-md-12">
                                    <div class="form-group">
                                       <label>Type Name</label>
                                       <input type="text" name="name" class="form-control" placeholder="type name">
                                    </div>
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
                           <th>Type Name</th>
                           <th>Date Created</th>
                           <th>Created By</th>
                           <th>Action</th>
                        </tr>
                     </thead>
                     <tbody>
                     <?php
                                                $select_type = $conn->prepare("SELECT * FROM tbl_medicine_type");
                                                $select_type->execute();
                                                if($select_type->rowCount() > 0)
                                                {
                                                    while($fetch_type = $select_type->fetch(PDO::FETCH_ASSOC))
                                                            {  
                                            ?>
         
                        <tr>
                           <td>
                           <span><?= $fetch_type['type_name']; ?></span>
                           </td>
                           <td>
                           <span><?= $fetch_type['created_date']; ?></span>
                           </td>
                           <td>
                           <span><?= $fetch_type['created_by']; ?></span>
                           </td>
                           <td class="text-right">
                              <!-- <a class="btn btn-sm btn-success" href="#"><i class="fa fa-pen"></i></a> -->
                              <!-- <a href="update_user.php?update=// $fetch_accounts['user_id']; " name="update"  class='btn btn-success'>update</a> -->
                             
                              <!-- <a   href="medicine-type.php?delete= //$fetch_type['type_id']; " class="btn btn-sm btn-danger"  data-toggle="modal" data-target="#delete"onclick="return confirm('delete this account?')"><i
                                    class="fa fa-trash"></i></a> -->
                                    <a href="medicine-type.php?delete=<?= $fetch_type['type_id']; ?>"
                                                class='btn btn-danger'onclick="return confirm('delete this type?');">delete</a>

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