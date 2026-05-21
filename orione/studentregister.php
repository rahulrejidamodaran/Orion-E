<!DOCTYPE html>
<html lang="en">
<?php 

require 'connect.php';

?>
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Student registration</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,600;1,700&family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Raleway:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">


</head>

<body>

  <!-- ======= Header ======= -->


  <header id="header" class="header d-flex align-items-center">

    <div class="container-fluid container-xl d-flex align-items-center justify-content-between">
      <a href="index.html" class="logo d-flex align-items-center">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.png" alt=""> -->
        <h1>Orion E<span>.</span></h1>
      </a>
      <nav id="navbar" class="navbar">
        <ul>

          <li><a href="login.php">Login</a></li>
          <li class="dropdown"><a href="#"><span>Registration</span> <i
                class="bi bi-chevron-down dropdown-indicator"></i></a>
            <ul>
              <li><a href="studentregister.php">Student</a></li>

              <li><a href="teacherregister.php">Teacher</a></li>

              <li><a href="alumniregister.php">Alumni</a></li>




            </ul>
          </li>

        </ul>
      </nav><!-- .navbar -->



    </div>
  </header><!-- End Header -->
  <!-- End Header -->

  <main id="main">

    <!-- ======= Breadcrumbs ======= -->
    <div class="breadcrumbs">

      <nav>
        <div class="container">
          <ol>
            <li><a href="index.html">Home</a></li>
            <li>Student</li>
            <li>Register</li>
          </ol>
        </div>
      </nav>
    </div><!-- End Breadcrumbs -->

    <section class="sample-page">
      <div class="container" data-aos="fade-up">


        <div class="col-lg-8 offset-2">

          <h2 class="text-center pb-2">Student Registration</h2>

          <form action="php/student_action.php" method="POST">

            <div class="row">
              <div class="col-md-6 form-group">Full name :
                <input type="text" name="full_name" class="form-control" id="name" style="height: 50px;"
                  pattern="^[A-Z][a-zA-Z\s]*$" placeholder="First letter should be capital..." required>
              </div>
              <div class="col-md-6 form-group mt-3 mt-md-0">Address :
                <input type="text" class="form-control" name="address" id="email " style="height: 50px;"
                  pattern="^[A-Z][a-zA-Z0-9\s\.,#-]+$" placeholder="Your Address" required>
              </div>
            </div>

            <div class="row mt-4">
              <div class="col-md-4 form-group ">Gender :
                <select class="form-select" name="gender">
                  <option selected disabled>Select Gender</option>
                  <option>Male</option>
                  <option>Female</option>
                  <option>Others</option>
                </select>
              </div>

              <div class="col-md-4 form-group mt-3 mt-md-0">Date-Of-Birth :
                <input type="date" class="form-control" name="dob" id="dob" placeholder="Your Dob" required>
              </div>
              <div class="col-md-4 form-group mt-3 mt-md-0">Blood-Group :
                <select class="form-select" name="blood">
                  <option selected disabled>Select Blood group</option>
                  <option>A+ve</option>
                  <option>B+ve</option>
                  <option>O+ve</option>
                  <option>AB+ve</option>
                  <option>A-ve</option>
                  <option>B-ve</option>
                  <option>O-ve</option>
                  <option>AB-ve</option>
                  <option>Others</option>
                </select>
              </div>
            </div>

            <!-- <div class="form-group mt-3">
              <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" required>
            </div>
            <div class="col-md-6 form-group">-->
            <div class="row mt-4">
              <div class="col-md-6 form-group">Email :

                <input type="email" name="email" class="form-control" id="email" placeholder="Your Email" required>
              </div>
              <div class="col-md-6 form-group mt-3 mt-md-0">Phone no :
                <input type="text" class="form-control" name="phone" id="ph" pattern="[1-9]{1}[0-9]{9}" minlength="10"
                  maxlength="10" placeholder="Your phone no." required>
              </div>
            </div>

            <div class="row mt-4">
              <div class="col-md-6 form-group">Password :

                <input type="password" name="password" class="form-control" id="pass" pattern="^[a-zA-Z0-9]{4,}$" placeholder="Minimum 4 characters... "
                  required>
              </div>
              <div class="col-md-6 form-group mt-3 mt-md-0">Confirm-password :
                <input type="password" class="form-control" name="confirm" id="confirm" pattern="^[a-zA-Z0-9]{4,}$"
                  placeholder="Re-enter Your password" required>
              </div> 
            </div>

            <div class="row mt-4">
              <div class="col-md-4 form-group">Course :
                <select class="form-select" name="course">
                  <option selected disabled>Select Course</option>
                  <?php

                  $sql = "select * from course;";
                  $data = select_data($sql);

                  while ($row = mysqli_fetch_assoc($data)) {
                    ?>


                    <option value="<?php echo $row['course_id']; ?>">
                      <?php echo $row['course']; ?>
                    </option>
                    <?php
                  }

                  ?>
                </select>
              </div>


              <div class="col-md-4 form-group mt-3 mt-md-0">Semester :
                <select class="form-select" name="sem">
                  <option selected disabled>Select Semester</option>
                  <option>1</option>
                  <option>2</option>
                  <option>3</option>
                  <option>4</option>
                  <option>5</option>
                  <option>6</option>
                </select>

              </div>

              
              <div class="col-md-4 form-group mt-3 mt-md-0">Admission No :
                <input type="text" class="form-control" name="admno" id="admno" placeholder="Your Admission no." pattern="^\d{4}$">
              </div>

              
            </div>
            


            <div class="row mt-4">

              <div class="text-center pt-3"><button type="submit" class="btn btn-success">Submit</button></div>
            </div>
          </form>
        </div><!-- End Contact Form -->
      </div>
    </section>

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">



    <div class="container mt-4">
      <div class="copyright">
        &copy; Copyright <strong><span>Orion e</span></strong>. Student Registration
      </div>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/impact-bootstrap-business-website-template/ -->
        <a href="index.html">HOME</a>
      </div>
    </div>

  </footer><!-- End Footer -->
  <!-- End Footer -->

  <a href="#" class="scroll-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>

  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>