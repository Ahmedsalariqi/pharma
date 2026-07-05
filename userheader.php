<?php
// Check if a session is already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is registered
$isRegistered = false; // Replace with your logic to determine if the user is registered

// Example: Check if the user is logged in
if (isset($_SESSION['id'])) {
    $isRegistered = true;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Pharma &mdash; Colorlib Template</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Rubik:400,700|Crimson+Text:400,400i" rel="stylesheet">
    <link rel="stylesheet" href="fonts/icomoon/style.css">

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/jquery-ui.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">


    <link rel="stylesheet" href="css/aos.css">

    <link rel="stylesheet" href="css/style.css">

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="dashboard/asset/fontawesome/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="css/style2.css">

</head>

<body>

    <div class="site-wrap">


        <div class="site-navbar py-2">

            <div class="search-wrap">
                <div class="container">
                    <a href="#" class="search-close js-search-close"><span class="icon-close2"></span></a>
                    <form action="#" method="post">
                        <input type="text" class="form-control" placeholder="Search keyword and hit enter...">
                    </form>
                </div>
            </div>

            <div class="container">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="logo">
                        <div class="site-logo">
                            <a href="" class="js-logo-clone">Pharma</a>
                        </div>

                    </div>
                    <div class="main-nav d-none d-lg-block">
                        <nav class="site-navigation text-right text-md-center" role="navigation">
                            <ul class="site-menu js-clone-nav d-none d-lg-block">
                                <li class="active"><a href="index.php">Home</a></li>
                                <li><a href="shop.php">Store</a></li>
                                <!-- <li class="has-children">
                                    <a href="#">Dropdown</a>
                                    <ul class="dropdown">
                                        <li><a href="#">Supplements</a></li>
                                        <li class="has-children">
                                            <a href="#">Vitamins</a>
                                            <ul class="dropdown">
                                                <li><a href="#">Supplements</a></li>
                                                <li><a href="#">Vitamins</a></li>
                                                <li><a href="#">Diet &amp; Nutrition</a></li>
                                                <li><a href="#">Tea &amp; Coffee</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="#">Diet &amp; Nutrition</a></li>
                                        <li><a href="#">Tea &amp; Coffee</a></li>

                                    </ul>
                                </li> -->
                                <li><a href="about.php">About</a></li>
                                <li><a href="contact.php">Contact</a></li>
                                <!-- <li><a href="login.php">login</a></li>
                                <li><a href="register.php">Register</a></li> -->

                                <a href="#"  style="margin: 25px;"class="icons-btn d-inline-block js-search-open">
                        <i class="fas fa-search"></i>
                        </a>

                        <a href="cart.php" class="icons-btn d-inline-block bag">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="number">2</span>
                    </a>
                            </ul>

                            
                        </nav>
                    </div>
                    <div class="icons">
                   

                    <?php
                    // Check if the user is registered

                    if ($isRegistered) {
                        // User is registered, display profile link
                        echo ' <a style="margin: 25px;" href="profile.php" class="icons-btn d-inline-block">
                        <i class="fas fa-user"></i>
                    </a>';
                        echo ' <a href="logout.php" class="icons-btn d-inline-block">
                        <i class="fas fa-sign-out-alt"></i>
                        </a>';
                    } else {
                        // User is not registered, display login link
                        
                            echo '<a style="margin: 25px;" href="login.php" class="icons-btn d-inline-block">
                                    <i class="fas fa-sign-in-alt"></i>
                                </a>';

                                

                            echo '<a href="register.php" class="icons-btn d-inline-block">
                                    <i class="fas fa-user-plus"></i>
                                </a>';
                    }
                    ?>
                       
                       
                           
                           

                       
                        <a href="#" class="site-menu-toggle js-menu-toggle ml-3 d-inline-block d-lg-none"><span class="icon-menu"></span></a>
                    </div>
                </div>
            </div>
        </div>