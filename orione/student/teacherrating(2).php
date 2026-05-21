<?php
require 'header.php';

$email = $_SESSION['email'];
$id = $_GET['id'];
$academic_id = $_GET['acid'];

echo " hai it is $academic_id";


?>

<link rel="stylesheet" type="text/css" href="style.css">


<main id="main" class="main">



  <div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="../index.html">Home</a></li>
        <li class="breadcrumb-item active">Student</li>
        <li class="breadcrumb-item active">Teacher Appraisal</li>


      </ol>
    </nav>
  </div><!-- End Page Title -->




  <?php
  $sql = "SELECT * FROM appraiser a, teacher t WHERE t.email=a.th_email and a.id='$id' ";



  $data = select_data($sql);
  $row = mysqli_fetch_assoc($data);
  $n = 1;


  $t_email = $row["email"];
  // echo $t_email;
  
  $t_sql = "select * from teacher where email='$t_email';";
  $tdata = select_data($t_sql);
  // echo $t_sql;
  $trow = mysqli_fetch_assoc($tdata);

  //$sql1="SELECT * FROM teacher where email='$email'";
  


  ?>




  <section class="section dashboard">
    <div class="row">

      <section class="section">
        <div class="row">




          <div class="col-lg-12">

            <div class="card">
              <div class="card-body">
                <h5 class="card-title text-center">Appraisal Form</h5>


                <div class="row g-0 pb-4">
                  <div class="col-md-3">
                    <img src="../uploads/profile/<?php echo $trow['img']; ?>" class="img-fluid rounded-start" alt="...">
                  </div>
                  <div class="col-md-4">
                    <div class="card-body">
                      <h5 class="card-title">
                        <?php echo $trow['full_name']; ?>
                      </h5>
                      <p class="card-text"><b style="color:#012970;" ;> Department: </b><B style="color:red">
                          <?php echo $trow['department']; ?>
                        </B>
                      </p>
                      <p class="card-text"><b style="color:#012970;" ;> Gender : </b><B style="color:red">
                          <?php echo $trow['gender']; ?>
                        </b><br></p>



                      <p class="card-text"><b style="color:#012970;" ;> Email: </b><B style="color:red">
                          <?php echo $trow['email']; ?>
                        </b>
                      </p>
                      <p class="card-text"><b style="color:#012970;" ;> Phone No. : </b><B style="color:red">
                          <?php echo $trow['phone']; ?>
                        </b><br></p>



                    </div>
                  </div>
                  <div class="col-md-5">

                    <h5 class="card-title text-center">Teacher Appraisal Form</h5>




                    <!-- Vertical Form -->
                    <form class="row g-3" action="php/appraisalaction.php" method="POST">
                      <div class="col-md-12">

                        <input type="hidden" name="appraisal_id" value="<?php echo $id; ?>">
                        <input type="hidden" name="academic_id" value="<?php echo $academic_id; ?>">






                        <label for="inputNanme4" class="form-label">1.Teaching Style</label>

                        <div class="rate">
                          <input type="radio" id="star5" name="rate_teaching" value="5" />
                          <label for="star5" title="text">5 stars</label>
                          <input type="radio" id="star4" name="rate_teaching" value="4" />
                          <label for="star4" title="text">4 stars</label>
                          <input type="radio" id="star3" name="rate_teaching" value="3" />
                          <label for="star3" title="text">3 stars</label>
                          <input type="radio" id="star2" name="rate_teaching" value="2" />
                          <label for="star2" title="text">2 stars</label>
                          <input type="radio" id="star1" name="rate_teaching" value="1" />
                          <label for="star1" title="text">1 star</label>
                        </div>

                      </div>
                      <div class="col-md-12">
                        <label for="inputEmail4" class="form-label">2.Clarity</label>

                        <div class="rate">
                          <input type="radio" id="star10" name="rate_clarity" value="5" />
                          <label for="star10" title="text">5 stars</label>
                          <input type="radio" id="star9" name="rate_clarity" value="4" />
                          <label for="star9" title="text">4 stars</label>
                          <input type="radio" id="star8" name="rate_clarity" value="3" />
                          <label for="star8" title="text">3 stars</label>
                          <input type="radio" id="star7" name="rate_clarity" value="2" />
                          <label for="star7" title="text">2 stars</label>
                          <input type="radio" id="star6" name="rate_clarity" value="1" />
                          <label for="star6" title="text">1 star</label>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <label for="inputPassword4" class="form-label">3.Communication</label>

                        <div class="rate">
                          <input type="radio" id="star15" name="rate_communication" value="5" />
                          <label for="star15" title="text">5 stars</label>
                          <input type="radio" id="star14" name="rate_communication" value="4" />
                          <label for="star14" title="text">4 stars</label>
                          <input type="radio" id="star13" name="rate_communication" value="3" />
                          <label for="star13" title="text">3 stars</label>
                          <input type="radio" id="star12" name="rate_communication" value="2" />
                          <label for="star12" title="text">2 stars</label>
                          <input type="radio" id="star11" name="rate_communication" value="1" />
                          <label for="star11" title="text">1 star</label>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <label for="inputAddress" class="form-label">4.Behaviour</label>

                        <div class="rate">
                          <input type="radio" id="star20" name="rate_behaviour" value="5" />
                          <label for="star20" title="text">5 stars</label>
                          <input type="radio" id="star19" name="rate_behaviour" value="4" />
                          <label for="star19" title="text">4 stars</label>
                          <input type="radio" id="star18" name="rate_behaviour" value="3" />
                          <label for="star18" title="text">3 stars</label>
                          <input type="radio" id="star17" name="rate_behaviour" value="2" />
                          <label for="star17" title="text">2 stars</label>
                          <input type="radio" id="star16" name="rate_behaviour" value="1" />
                          <label for="star16" title="text">1 star</label>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <label for="inputAddress" class="form-label">5.Punctuality</label>

                        <div class="rate">
                          <input type="radio" id="star25" name="rate_punctuality" value="5" />
                          <label for="star25" title="text">5 stars</label>
                          <input type="radio" id="star24" name="rate_punctuality" value="4" />
                          <label for="star24" title="text">4 stars</label>
                          <input type="radio" id="star23" name="rate_punctuality" value="3" />
                          <label for="star23" title="text">3 stars</label>
                          <input type="radio" id="star22" name="rate_punctuality" value="2" />
                          <label for="star22" title="text">2 stars</label>
                          <input type="radio" id="star21" name="rate_punctuality" value="1" />
                          <label for="star21" title="text">1 star</label>
                        </div>
                      </div>


                      <div class="col-12">
                        <label for="review" class="form-label">Comments</label>
                        <textarea class="form-control" name="comm" id="review" required></textarea>
                      </div>
                      <div class="text-center">
                        <button type="submit" class="btn btn-success">Submit</button>
                        <button type="reset" class="btn btn-secondary">Reset</button>



                      </div>




                    </form><!-- Vertical Form -->

                  </div>
                </div>


              </div>

            </div>
          </div>

        </div>
      </section>




</main><!-- End #main -->
</body>

</html>


<?php

echo "user :";
echo $email;

?>




</div>
</section>






</main><!-- End #main -->






<?php


require 'footer.html';

?>