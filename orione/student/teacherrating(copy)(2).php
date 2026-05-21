<?php
require 'header.php';

$email = $_SESSION['email'];
$id = $_GET['id'];
$academic_id = $_GET['acid'];

echo" hai it is $academic_id";


?>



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
                    <div class="col-md-4">
                      <img src="../uploads/profile/<?php echo $trow['img']; ?>" class="img-fluid rounded-start" alt="...">
                    </div>
                    <div class="col-md-8">
                      <div class="card-body">
                        <h5 class="card-title"><?php echo $trow['full_name'];?></h5>
                        <p class="card-text"><b style="color:#012970;";> Department: </b><B><?php echo $trow['department'];?></B>
                          </p>
                          <p class="card-text"><b style="color:#012970;";> Gender : </b><B><?php echo $trow['gender'];?></b><br></p>

                         

                          <p class="card-text"><b style="color:#012970;";> Email:  </b><B><?php echo $trow['email'];?></b>
                          </p>
                          <p class="card-text"><b style="color:#012970;";> Phone No. :  </b><B><?php echo $trow['phone'];?></b><br></p>

                         
                          
                      </div>
                    </div>
                  </div><hr>
                  <h5 class="card-title text-center">Teacher Appraisal Form</h5>
              

             

                <!-- Vertical Form -->
                <form class="row g-3" action="php/appraisalaction.php" method="POST">
                  <div class="col-6">

                  <input type="hidden" name="appraisal_id" value="<?php echo $id; ?>">
<input type="hidden" name="academic_id" value="<?php echo $academic_id; ?>">

                    <label for="inputNanme4" class="form-label">1.Teaching Style</label>
                    <select class="form-select" name="style"  required>
                      <option selected disabled>Rate</option>
                      <option>1</option>
                      <option>2</option>
                      <option>3</option>
                      <option>4</option>
                      <option>5</option>
                    </select>
                  </div>
                  <div class="col-6">
                    <label for="inputEmail4" class="form-label">2.Clarity</label>
                    <select class="form-select" name="clarity"  required>
                      <option selected disabled>Rate</option>
                      <option>1</option>
                      <option>2</option>
                      <option>3</option>
                      <option>4</option>
                      <option>5</option>
                    </select>
                  </div>
                  <div class="col-4">
                    <label for="inputPassword4" class="form-label">3.Communication</label>
                    <select class="form-select" name="co">
                      <option selected disabled>Rate</option>
                      <option>1</option>
                      <option>2</option>
                      <option>3</option>
                      <option>4</option>
                      <option>5</option>
                    </select>
                  </div>
                  <div class="col-4">
                    <label for="inputAddress" class="form-label">4.Behaviour</label>
                    <select class="form-select" name="behave">
                      <option selected disabled>Rate</option>
                      <option>1</option>
                      <option>2</option>
                      <option>3</option>
                      <option>4</option>
                      <option>5</option>
                    </select>
                  </div>
                  <div class="col-4">
                    <label for="inputAddress" class="form-label">5.Punctuality</label>
                    <select class="form-select" name="pun">
                      <option selected disabled>Rate</option>
                      <option>1</option>
                      <option>2</option>
                      <option>3</option>
                      <option>4</option>
                      <option>5</option>
                    </select>
                  </div>

                  <div class="col-12">
                    <label for="review" class="form-label">Comments</label>
                    <textarea class="form-control" name="comm" id="review"></textarea>
                  </div>
                  <div class="text-center">
                    <button type="submit" class="btn btn-primary" >Submit</button>
                    <button type="reset" class="btn btn-secondary">Reset</button>



                  </div>




                </form><!-- Vertical Form -->

              </div>
            </div>

          </div>
      </section>




</main><!-- End #main -->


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