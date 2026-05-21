<?php
 require 'header.php';
 
 $email=$_SESSION['email'];
 ?>
 
 


</head>

   <main id="main" class="main">
 
     <div class="pagetitle">
     
       <nav>
         <ol class="breadcrumb">
           
          
           <li class="breadcrumb-item active">Teacher Appraisal</li>
           <li class="breadcrumb-item active">Add Appraisal</li>
         </ol>
       </nav>
     </div><!-- End Page Title -->
 
     <section class="section dashboard">
       <div class="row">
 
       <section class="section">
       <div class="row">

    <center>

       <div class="col-lg-6">


       <div class="card">
            <div class="card-body">
              <h5 class="card-title">Teacher's Appraisal Form</h5>

              <!-- No Labels Form -->
              <form class="row g-3" action="php/appraiseraction.php" method="POST">
                <div class="col-md-12">
                <select class="form-select" id="tt" name="teacher" aria-label="State">
                            <option selected disabled>Select Teacher</option>

                            <?php
                            $sql = "SELECT * FROM teacher t,login l where l.status=1 and t.email=l.email";


                            $data = select_data($sql);
                            $n = 0;



                            while ($row = mysqli_fetch_assoc($data)) {

                                ?>
                                <option value="<?php echo $row['email']; ?>">
                                    <?php echo $row['full_name']; ?> (
                                    <?php echo $row['department']; ?>)
                                </option>

                                <?php
                            }
                            ?>
                </select>
                        </div>

                        <div class="col-md-4">
                
          
            <input type="hidden" class="form-control" id="floatingDate" name="12" placeholder="Date">
            </div>

                        
            <div class="col-md-4">
            <label for="floatingDate"> Ending Date</label>
            <input type="date" class="form-control" id="floatingDate" name="date" placeholder="Date">
            </div>
                
                
                <div class="col-md-4">
               
          
            <input type="hidden" class="form-control" id="floatingDate" name="0" placeholder="Date">
            </div>
            
          
       
                
              
                </div>
                            
                <div class="text-center">
                  <button type="submit" class="btn btn-success">Submit</button>
                  <button type="reset" class="btn btn-secondary">Reset</button>
                </div>
              </form><!-- End No Labels Form -->

            </div>
          </div>
          </center>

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