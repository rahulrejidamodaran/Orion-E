<?php
require 'header.php';

$email=$_SESSION['email'];
?>

  <main id="main" class="main">

    <div class="pagetitle">
      
      <nav>
        <ol class="breadcrumb">
         
          <li class="breadcrumb-item active">Student</li>
          <li class="breadcrumb-item active">Active Events</li>

        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section dashboard">
      <div class="row">

      <section class="section">
      <div class="row">
        <div class="col-lg-12">

         
         
            <h5 class="card-title"> 
       ACTIVE Events
            </h5>

            <div class="row">
                <?php 

              date_default_timezone_set('Asia/Kolkata'); // Set your desired timezone here
              $time = date("H"); 

           
               date_default_timezone_set('Asia/Kolkata');
               $date = date("Y-m-d"); 
               $sql = "SELECT * FROM `event` WHERE date ='$date' and $time BETWEEN stime AND etime-1";


                $data=select_data($sql);

                $n=1;

                while ($row = mysqli_fetch_assoc($data)) {


                  
                  ?>
                   <div class="col-md-4">

                  <!-- Card with an image on left -->
                  <div class="card ">
          
                <img src="../uploads/events/event_<?php echo $row['eventid'] ?>.jpg" class="img-fluid rounded-start" alt="...">
              
                <div class="card-body">
                 <!-- <h3 class="card-title"><?php //echo $row['title'] ?></h3>-->

                  <h5 class="card-title" style="padding-bottom:0px;text-transform:capitalize;"><?php echo $row['title'] ?></h5>
              <!--<p class="card-text" style="font-size:80%;text-transform:capitalize;text-align:justify;margin-bottom:8px;"><?php echo $row['venue'] ?></p>-->
              
                
              <p style="text-transform:capitalize;margin-bottom:8px;"> <i class="bi bi-geo-alt-fill"></i> <?php echo $row['venue'] ?></p>

              <p style="text-transform:capitalize;"> <i class="bi bi-clock-fill"></i> <?php echo $row['date'].", ".$row['stime'].":00 Hr - ".$row['etime'].":00 Hr"; ?></p>
                
              <div class="btn-group col-lg-4">
                        <a href="eventdetails(up).php?eventid=<?php echo $row['eventid'];?>" class="btn btn-success">Info</a>
                      </div>
               
                 
                  
                </div>
              </div>
            
          </div><!-- End Card with an image on left -->
   



                  <?php
                  }
                  ?>
               
            </div>
          </div>

      
    </section>

  </main><!-- End #main -->


      <?php 

      echo "Student:";
      echo $email;

      ?>




      </div>
    </section>

  </main><!-- End #main -->

<?php 



require 'footer.html';

?>