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

   <aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-color: rgba(44,62,80);">
                        <!-- Brand Logo -->
            <a href="index.php" class="brand-link animated swing">
            <img src="../asset/img/logo.png" alt="DSMS Logo" width="200">
            </a>
            <!-- Sidebar -->
            <div class="sidebar" style="margin-top: -65px">
               <!-- Sidebar user panel (optional) -->
               <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                  <div class="image">
                     <img src="../asset/img/profile.png" class="img-circle elevation-2" alt="User Image">
                  </div>
                  <div class="info">
                     <a href="#" class="d-block">John Doe</a>
                  </div>
               </div>
<nav class="mt-2">
                  <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                     <li class="nav-item">
                        <a href="index.php" class="nav-link">
                           <i class="nav-icon fa fa-clinic-medical"></i>
                           <p>
                              Dashboard
                           </p>
                        </a>
                     </li>

                       <li class="nav-item">
                        <a href="user.php" class="nav-link">
                        <i class="fa fa-plus-circle"></i> 
                           <p>
                              users
                           </p>
                        </a>
                     </li>
                  
                     <li class="nav-item">
                        <a href="medicine-type.php" class="nav-link">
                           <i class="nav-icon fa fa-pills"></i>
                           <p>
                              Medicine Type
                           </p>
                        </a>
                     </li>
                     <li class="nav-item">
                        <a href="medicine-category.php" class="nav-link">
                           <i class="nav-icon fa fa-tablets"></i>
                           <p>
                              Medicine Category
                           </p>
                        </a>
                     </li>

                     <li class="nav-item">
                        <a href="supplier.php" class="nav-link">
                           <i class="nav-icon fa fa-truck"></i>
                           <p>
                              Supplier
                           </p>
                        </a>
                     </li>
                     <li class="nav-item">
                        <a href="#" class="nav-link">
                           <i class="nav-icon fas fa-capsules"></i>
                           <p>
                              Medicine
                           </p>
                              <i class="right fas fa-angle-left"></i>
                        </a>
                        <ul class="nav nav-treeview">
                           <li class="nav-item">
                              <a href="add-medicine.php" class="nav-link">
                                 <i class="nav-icon fa fa-plus"></i>
                                 <p>Add</p>
                              </a>
                           </li>
                           <li class="nav-item">
                              <a href="manage-medicine.php" class="nav-link">
                                 <i class="nav-icon fa fa-list"></i>
                                 <p>Manage</p>
                              </a>
                           </li>
                        </ul>
                     </li>
                     <li class="nav-item">
                        <a href="#" class="nav-link">
                           <i class="nav-icon fa fa-arrow-circle-right"></i>
                           <p>
                              Receiving
                           </p>
                              <i class="right fas fa-angle-left"></i>
                        </a>
                        <ul class="nav nav-treeview">
                           <li class="nav-item">
                              <a href="add-receive.php" class="nav-link">
                                 <i class="nav-icon fa fa-plus"></i>
                                 <p>Receive</p>
                              </a>
                           </li>
                           <li class="nav-item">
                              <a href="manage-receive.php" class="nav-link">
                                 <i class="nav-icon fa fa-list"></i>
                                 <p>Manage</p>
                              </a>
                           </li>
                        </ul>
                     </li>
                     <li class="nav-item">
                        <a href="#" class="nav-link">
                           <i class="nav-icon fa fa-arrow-circle-left"></i>
                           <p>
                              Return
                           </p>
                              <i class="right fas fa-angle-left"></i>
                        </a>
                        <ul class="nav nav-treeview">
                           <li class="nav-item">
                              <a href="add-return.php" class="nav-link">
                                 <i class="nav-icon fa fa-plus"></i>
                                 <p>Return</p>
                              </a>
                           </li>
                           <li class="nav-item">
                              <a href="manage-return.php" class="nav-link">
                                 <i class="nav-icon fa fa-list"></i>
                                 <p>Manage</p>
                              </a>
                           </li>
                        </ul>
                     </li>
                     <li class="nav-item">
                        <a href="#" class="nav-link">
                           <i class="nav-icon fa fa-layer-group"></i>
                           <p>
                              Stocks
                           </p>
                              <i class="right fas fa-angle-left"></i>
                        </a>
                        <ul class="nav nav-treeview">
                           <li class="nav-item">
                              <a href="add-stock.php" class="nav-link">
                                 <i class="nav-icon fa fa-plus"></i>
                                 <p>Add</p>
                              </a>
                           </li>
                           <li class="nav-item">
                              <a href="manage-stock.php" class="nav-link">
                                 <i class="nav-icon fa fa-list"></i>
                                 <p>Manage</p>
                              </a>
                           </li>
                        </ul>
                     </li>
                     <li class="nav-item">
                        <a href="#" class="nav-link">
                           <i class="nav-icon fa fa-file-prescription"></i>
                           <p>
                              Request
                           </p>
                              <i class="right fas fa-angle-left"></i>
                        </a>
                        <ul class="nav nav-treeview">
                           <li class="nav-item">
                              <a href="add-request.php" class="nav-link">
                                 <i class="nav-icon fa fa-plus"></i>
                                 <p>Add</p>
                              </a>
                           </li>
                           <li class="nav-item">
                              <a href="manage-request.php" class="nav-link">
                                 <i class="nav-icon fa fa-list"></i>
                                 <p>Manage</p>
                              </a>
                           </li>
                        </ul>
                     </li>
                     <li class="nav-item">
                        <a href="database.php" class="nav-link">
                           <i class="nav-icon fa fa-database"></i>
                           <p>
                              Database
                           </p>
                        </a>
                     </li>
                  
                  </ul>
               </nav>
               <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
         </aside>
         <script src="../asset/jquery/jquery.min.js"></script>
      <script src="../asset/js/adminlte.js"></script>
      </body>
</html>