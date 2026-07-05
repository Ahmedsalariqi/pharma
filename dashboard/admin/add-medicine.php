<?php
include('adminheader.php');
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





 

if(isset($_POST['submit'])){

   $batch = $_POST['batch'];
   $batch= filter_var($batch, FILTER_SANITIZE_STRING);
   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $spec= $_POST['spec'];
   $sepc= filter_var($spec, FILTER_SANITIZE_STRING);
   $cat = $_POST['cat'];
   $cat = filter_var($cat, FILTER_SANITIZE_STRING);
   $type = $_POST['type'];
   $type = filter_var($type, FILTER_SANITIZE_STRING);
   $supname = $_POST['supname'];
   $supname = filter_var($supname, FILTER_SANITIZE_STRING);
   $meas = $_POST['meas'];
   $meas = filter_var($meas, FILTER_SANITIZE_STRING);
   $remark = $_POST['remark'];
   $remark = filter_var($remark, FILTER_SANITIZE_STRING);
   $rtprice = $_POST['rtprice'];
   $rtprice = filter_var($rtprice, FILTER_SANITIZE_STRING);
   $price = $_POST['price'];
   $price = filter_var($price, FILTER_SANITIZE_STRING);
   $date = $_POST['date'];
   $date = filter_var($date, FILTER_SANITIZE_STRING);
   $qt = $_POST['qt'];
   $qt = filter_var($qt, FILTER_SANITIZE_STRING);
   $imagetype=$_FILES["image"]["type"];
   $imagename=$_FILES["image"]["name"];
   $imagetmp_name=$_FILES["image"]["tmp_name"];
    move_uploaded_file($imagetmp_name,"../../upload/". $imagename);
    $image="upload/".$imagename;
   $created_by = $_SESSION['id'];
   $select_medicine = $conn->prepare("SELECT * FROM tbl_medicine WHERE name = ? ");
   $select_medicine->execute([$name]);
   $select_medicine->fetch(PDO::FETCH_ASSOC);

   if($select_medicine->rowCount() > 0){
      $message[] = 'medcine already exists!';
      
   }
   else if (empty($batch) or empty($name) or empty($spec) or empty($cat) or empty($type) or empty($supname) or empty($meas) or empty($remark) or empty($price) or empty($rtprice) or empty($date) or empty($qt) or empty($_FILES))
   {
      $message['error'] = 'this feild must not be empty!';
      

   }
   else{
      
         $insert_medicine = $conn->prepare("INSERT INTO tbl_medicine(batch_no,name,specification,image,category_id,type_id,supplier_id,measurement,remarks,price,retail_price,quantity_on_hand,expiry_date,created_by) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
         $insert_medicine->execute([$batch,$name,$spec,$image,$cat,$type,$supname,$meas,$remark,$price,$rtprice,$qt,$date,$created_by]);
         $select_medicine = $conn->prepare("SELECT * FROM tbl_medicine WHERE name = ? ");
         $select_medicine->execute([$name]);
         $row = $select_medicine->fetch(PDO::FETCH_ASSOC);
         if($select_medicine->rowCount() > 0){
            
             header('location:manage-medicine.php');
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

include('sidebar.php');
?>
         <!-- Main content -->
         <section class="content">
            <div class="container-fluid">
               <div class="card card-info">
                  <div class="card-header">
                     <h3 class="card-title">Medicine Information</h3>
                  </div>
                  <!-- /.card-header -->
                  <!-- form start -->
                  <form method="post" enctype="multipart/form-data">
                     <div class="card-body">
                        <div class="row">
                           <div class="col-md-12">
                              <div class="card-header">
                                 <span class="fa fa-capsules"> Medicine Information</span>
           

                              </div>
                              <div class="row">
                                 <div class="col-md-4">
                                    <div class="form-group">
                                       <!-- this is the form for add medicine  -->
                                       <label>Batch Number</label>
                                       <input type="text" name="batch" class="form-control" placeholder="BTCH-123">
                                       <span style="color:red">
                                       <?php
                                     if (isset($message['error'])) echo  $message['error'];
                                     ?>
                                        </span>
                                    </div>
                                 </div>
                                 <div class="col-md-4">
                                    <div class="form-group">
                                       <label>Name</label>
                                       <input type="text" name="name"  class="form-control" placeholder="medicine name">
                                       <span style="color:red">
                                       <?php
                                     if (isset($message['error'])) echo  $message['error'];
                                     ?>
                                        </span>
                                    </div>
                                 </div>
                                 <div class="col-md-4">
                                    <div class="form-group">
                                       <label>Specification</label>
                                       <input type="text" name="spec" class="form-control" placeholder="specs">
                                       <span style="color:red">
                                       <?php
                                     if (isset($message['error'])) echo  $message['error'];
                                     ?>
                                        </span>
                                    </div>
                                 </div>
                                 <div class="col-md-3">
                                    <div class="form-group">
                                       <label>Category Name</label>
                                       <select name="cat" class="form-control">
                                       <?php
                                                $select_category = $conn->prepare("SELECT * FROM tbl_medicine_category");
                                                $select_category->execute();
                                                if($select_category->rowCount() > 0)
                                                {
                                                    while($fetch_category = $select_category->fetch(PDO::FETCH_ASSOC))
                                                            {  
                                            ?>
                                         <option value="<?= $fetch_category['category_id']; ?>"><?= $fetch_category['category_name']; ?></option>
                                          <!-- <option>Category 2</option> -->
                                          <?php
                                            } 
                                        }

                                        else
                                            {
                                                echo '<p class="empty">no accounts available</p>';
                                            }

                                    ?>
                                       </select>
                                       <span style="color:red">
                                       <?php
                                     if (isset($message['error'])) echo  $message['error'];
                                     ?>
                                        </span>
                                    </div>
                                 </div>
                                 <div class="col-md-3">
                                    <div class="form-group">
                                       <label>Type Name</label>
                                       <select name="type" class="form-control">
                                          <?php
                                       $select_type = $conn->prepare("SELECT * FROM tbl_medicine_type");
                                       $select_type->execute();
                                       if($select_type->rowCount() > 0)
                                    {
                                       while($fetch_type = $select_type->fetch(PDO::FETCH_ASSOC))
                                    {  
                                    ?>
                                 <option value="<?= $fetch_type['type_id']; ?>"><?= $fetch_type['type_name']; ?></option>
                                 <!-- <option>Category 2</option> -->
                                 <?php
                                    } 
                                    }
                                    else
                                    {
                                        echo '<p class="empty">no accounts available</p>';
                                    }
                                    
                                    ?>

                                            </select>
                                            <span style="color:red">
                                       <?php
                                     if (isset($message['error'])) echo  $message['error'];
                                     ?>
                                        </span>
                                    </div>
                                 </div>
                                 <div class="col-md-3">
                                    <div class="form-group">
                                    <label>Supplier Name</label>
                                       <select name="supname" class="form-control">
                                       <?php
                                                $select_supplier = $conn->prepare("SELECT * FROM tbl_supplier");
                                                $select_supplier->execute();
                                                if($select_supplier->rowCount() > 0)
                                                {
                                                    while($fetch_supplier = $select_supplier->fetch(PDO::FETCH_ASSOC))
                                                            {  
                                            ?>
                                         <option value="<?= $fetch_supplier['supplier_id']; ?>"><?= $fetch_supplier['supplier_name']; ?></option>
                                          <!-- <option>Category 2</option> -->
                                          <?php
                                            } 
                                        }

                                        else
                                            {
                                                echo '<p class="empty">no accounts available</p>';
                                            }

                                    ?>
                                       </select>
                                       <span style="color:red">
                                       <?php
                                     if (isset($message['error'])) echo  $message['error'];
                                     ?>
                                        </span>
                                    </div>
                                 </div>
                                 <div class="col-md-3">
                                    <div class="form-group">
                                       <label>Measurement</label>
                                       <select name="meas" class="form-control">
                                                <option value="100 mg">100 mg</option>
                                                <option value="200 mg">200 mg</option>
                                                <option value="300 mg">300 mg</option>
                                                <option value="400 mg">400 mg</option>
                                                <option value="500 mg">500 mg</option>
                                                
                                            </select>
                                            <span style="color:red">
                                       <?php
                                     if (isset($message['error'])) echo  $message['error'];
                                     ?>
                                        </span>
                       
                                    </div>
                                 </div>
                                 <div class="col-md-3">
                                    <div class="form-group">
                                       <label>Remarks</label>
                                       <input type="text" name="remark" class="form-control" placeholder="remarks">
                                       <span style="color:red">
                                        <?php
                                     if (isset($message['error'])) echo  $message['error'];
                                     ?> 
                                        </span>
                                    </div>
                                 </div>
                                 <div class="col-md-3">
                                    <div class="form-group">
                                       <label>Price</label>
                                       <input type="number " name="price" class="form-control" placeholder="price">
                                       <span style="color:red">
                                       <?php
                                     if (isset($message['error'])) echo  $message['error'];
                                     ?>
                                        </span>
                                    </div>
                                 </div>
                                 <div class="col-md-3">
                                    <div class="form-group">
                                       <label>RetailPrice</label>
                                       <input type="number" name="rtprice" class="form-control" placeholder="price">
                                       <span style="color:red">
                                       <?php
                                     if (isset($message['error'])) echo  $message['error'];
                                     ?>
                                        </span>
                                    </div>
                                 </div>
  
                                 <div class="col-md-3">
                                    <div class="form-group">
                                       <label>Expiry Date</label>
                                       <input type="date" name="date" class="form-control" >
                                       <span style="color:red">
                                       <?php
                                     if (isset($message['error'])) echo  $message['error'];
                                     ?>
                                        </span>
                                    </div>
                                 </div>
                                 <div class="col-md-3">
                                    <div class="form-group">
                                       <label>Quantity on Hand</label>
                                       <input type="number" name="qt" class="form-control" placeholder="quantity">
                                       <span style="color:red">
                                       <?php
                                     if (isset($message['error'])) echo  $message['error'];
                                     ?>
                                        </span>
                                    </div>
                                 </div>
                                 <div class="col-md-3">
                                    <div class="form-group">
                                       <label>Medcine Image</label>
                                       <input type="file" name="image" class="form"  >
                                       <span style="color:red">
                                       <?php
                                     if (isset($message['error'])) echo  $message['error'];
                                     ?>
                                        </span>
                                    </div>
                              </div>
                           </div>
                        </div>

                     </div>
                     <!-- /.card-body -->

                     <div class="card-footer">
                        <button type="submit" name="submit" class="btn btn-primary">Save</button>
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