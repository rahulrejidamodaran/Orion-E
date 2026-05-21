<?php
require '../connect.php';


session_start();

$email=$_SESSION['email'];

$sql="SELECT * FROM `login` WHERE email='$email'";

$data=select_data($sql);

$user=mysqli_fetch_assoc($data);

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title></title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: NiceAdmin - v2.2.2
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="../index.html" class="logo d-flex align-items-center">
        <img src="assets/img/logo.png" alt="">
        <span style="color:green"; class="d-none d-lg-block">Orion E</span>
      </a>
     <!-- <i class="bi bi-list toggle-sidebar-btn"></i>-->
    </div><!-- End Logo -->
<!--
    <div class="search-bar">
      <form class="search-form d-flex align-items-center" method="POST" action="#">
        <input type="text" name="query" placeholder="Search" title="Enter search keyword">
        <button type="submit" title="Search"><i class="bi bi-search"></i></button>
      </form>
    </div><!- End Search Bar -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li><!-- End Search Icon-->

       

          
            
            
          </a><!-- End Notification Icon -->

          

           
          <!-- End Messages Dropdown Items -->

        </li><!-- End Messages Nav -->

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="assets/img/profile-img.jpg" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2">Admin</span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>Admin</h6>
              <span>Administrative</span>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="#">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

           

            <li>
              <a class="dropdown-item d-flex align-items-center" href="php/logout.php">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link " href="index.php">
        <i class="bi bi-grid"></i></i>
          <span>Admin Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-person"></i>
</i><span>Student Management</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav" class="nav-content collapse "data-bs-parent="#sidebar-nav">
          <li>
            <a href="userlist.php">
              <i class="bi bi-circle"></i><span>Userlist</span>
            </a>
          </li>
        <li>
            <a href="pending.php">
              <i class="bi bi-circle"></i><span>Pending Users</span>
            </a>
          </li>
          <li>
            <a href="rejected.php">
              <i class="bi bi-circle"></i><span>Rejected Users</span>
            </a>
          </li>
          <li>
            <a href="suspended.php">
              <i class="bi bi-circle"></i><span>Suspended Users</span>
            </a>
          </li>
        
        </ul>
      </li><!-- End Components Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#forms-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-person-fill"></i>
</i><span>Teacher Management</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="forms-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
          <a href="userlist(T).php">
              <i class="bi bi-circle"></i><span>Userlist</span>
            </a>
          </li>
        <li>
            <a href="pending(T).php">
              <i class="bi bi-circle"></i><span>Pending Users</span>
            </a>
          </li>
          <li>
            <a href="rejected(T).php">
              <i class="bi bi-circle"></i><span>Rejected Users</span>
            </a>
          </li>
          <li>
            <a href="suspended(T).php">
              <i class="bi bi-circle"></i><span>Suspended Users</span>
            </a>
          </li>
        </ul>
      </li><!-- End Forms Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tables-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-person-check"></i>
<span>Alumni Management</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
          <a href="userlist(A).php">
              <i class="bi bi-circle"></i><span>Userlist</span>
            </a>
          </li>
        <li>
            <a href="pending(A).php">
              <i class="bi bi-circle"></i><span>Pending Users</span>
            </a>
          </li>
          <li>
            <a href="rejected(A).php">
              <i class="bi bi-circle"></i><span>Rejected Users</span>
            </a>
          </li>
          <li>
            <a href="suspended(A).php">
              <i class="bi bi-circle"></i><span>Suspended Users</span>
            </a>
          </li>
        </ul>
      </li><!-- End Tables Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#charts-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-calendar-event"></i><span>Event management</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="charts-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="createevent.php">
              <i class="bi bi-circle"></i><span>Create Events</span>
            </a>
          </li>
          <li>
            <a href="upcomingevent.php">
              <i class="bi bi-circle"></i><span>Upcoming Events</span>
            </a>
          </li>
          <li>
            <a href="activeevent.php">
              <i class="bi bi-circle"></i><span>Active Events</span>
            </a>
          </li>
          </li>
          <li>
            <a href="completedevents.php">
              <i class="bi bi-circle"></i><span>Completed Events</span>
            </a>
          </li>
        </ul>
      </li><!-- End Charts Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#icons-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-chat-dots-fill"></i><span>Complaint Management</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="icons-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="newcomplaints.php">
              <i class="bi bi-circle"></i><span>New complaints</span>
            </a>
          </li>
          <li>
            <a href="oldcomplaints.php">
              <i class="bi bi-circle"></i><span>Old complaints</span>
            </a>
          </li>
        
        </ul>

      
      </li><!-- End Icons Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#icons-nav2" data-bs-toggle="collapse" href="#">
        <i class="bi bi-clipboard-check"></i><span>Acadamic Management</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="icons-nav2" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="studentmanagement.php">
              <i class="bi bi-circle"></i><span>Student Management</span>
            </a>
          </li>
          <li>
            <a href="teachermanagement.php">
              <i class="bi bi-circle"></i><span>Teacher Management</span>
            </a>
          </li>
        
        </ul>
      
      </li><!-- End Icons Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#icons-nav4" data-bs-toggle="collapse" href="#">
        <i class="bi bi-stars"></i><span>Teacher Appraisal</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="icons-nav4" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="addappraiser.php">
              <i class="bi bi-circle"></i><span>Add Appraisal</span>
            </a>
          </li>
          <li>
            <a href="viewappraiser.php">
              <i class="bi bi-circle"></i><span>View Appraisal</span>
            </a>
          </li>
         

          
        
        </ul>

      
      </li><!-- End Icons Nav -->

      

     
<!--
      <li class="nav-heading">Pages</li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="users-profile.html">
          <i class="bi bi-person"></i>
          <span>Profile</span>
        </a>
      </li><!- End Profile Page Nav ->

      <li class="nav-item">
        <a class="nav-link collapsed" href="pages-faq.html">
          <i class="bi bi-question-circle"></i>
          <span>F.A.Q</span>
        </a>
      </li><!- End F.A.Q Page Nav ->

      <li class="nav-item">
        <a class="nav-link collapsed" href="pages-contact.html">
          <i class="bi bi-envelope"></i>
          <span>Contact</span>
        </a>
      </li><!-- End Contact Page Nav ->

      <li class="nav-item">
        <a class="nav-link collapsed" href="pages-register.html">
          <i class="bi bi-card-list"></i>
          <span>Register</span>
        </a>
      </li><!-- End Register Page Nav ->

      <li class="nav-item">
        <a class="nav-link collapsed" href="pages-login.html">
          <i class="bi bi-box-arrow-in-right"></i>
          <span>Login</span>
        </a>
      </li><!-- End Login Page Nav ->

      <li class="nav-item">
        <a class="nav-link collapsed" href="pages-error-404.html">
          <i class="bi bi-dash-circle"></i>
          <span>Error 404</span>
        </a>
      </li><!-- End Error 404 Page Nav ->

      <li class="nav-item">
        <a class="nav-link collapsed" href="pages-blank.html">
          <i class="bi bi-file-earmark"></i>
          <span>Blank</span>
        </a>
      </li><!-- End Blank Page Nav -->

    </ul>

  </aside><!-- End Sidebar-->