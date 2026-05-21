<?php
require 'header.php';

$email = $_SESSION['email'];
$eventid=$_GET['eventid'];
?>

<main id="main" class="main">

    <div class="pagetitle">
        
        <nav>
           
        </nav>
    </div><!-- End Page Title -->

    <section class="section dashboard">
        <div class="row">

            <section class="section">
                <div class="row">
                    <div class="col-lg-12">

                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                   
                                </h5>



                                <!-- Table with stripped rows -->
                                <table class="table datatable">
                                    <thead>
                                        <tr>
                                            
                                            
                                            <th style="color:green"scope="col">Event Name</th>
                                            <th style="color:green"scope="col">Venue</th>
                                            <th style="color:green"scope="col">Date</th>
                                            <th style="color:green"scope="col">Starting Time</th>
                                            <th style="color:green"scope="col">Ending Time</th>
                                            <th style="color:green"scope="col">Instructions</th>
                                            <th style="color:green"scope="col">Coordinator</th>

                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php

                                        date_default_timezone_set('Asia/Kolkata');
                                        $date = date("Y-m-d");
                                        $sql = "SELECT * FROM `event` WHERE eventid='$eventid'";
                                        //echo $sql;


                                        $data = select_data($sql);

                                        $n = 1;

                                        $row = mysqli_fetch_assoc($data)
                                          
                                            ?>

                                             <!-- Card with titles, buttons, and links -->
          <div class="card">
            <div class="card-body">
            <img src="../uploads/events/event_<?php echo $row['eventid'] ?>.jpg" class="img-fluid rounded-start" alt="...">
              
           
            </div>
          </div>
                    
                                            <tr>
                                                
                                             
                                                <td><b style="color:#012970;">
                                                    <?php echo $row['title'] ?></b>
                                                </td>
                                                <td style="color:#012970;">
                                                    <?php echo $row['venue'] ?>
                                                </td>
                                                <td style="color:#012970;">
                                                    <?php echo $row['date'] ?>
                                                </td>
                                                <td><b style="color:#012970;">
                                                    <?php echo $row['stime'] ?>:00</b>
                                                </td>
                                                <td><b style="color:#012970;">
                                                    <?php echo $row['etime'] ?>:00</b>
                                                </td>
                                                
                                                <td>
                          <div class="btn-group">
                            <a style="color:white"class="btn btn-success" data-bs-toggle="modal" data-bs-target="#verticalycentered2"
                              onclick="passdes('<?php echo $row['instructions'] ?>')">View instructions</a>

                          </div>
                        </td>
                                                <td style="color:#012970;">
                                                    <?php echo $row['coordinator'] ?>
                                                </td>
                                            </tr>

                                            <?php
                                        
                                        ?>

                                    </tbody>
                                </table>
                                <!-- End Table with stripped rows -->

                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <div class="modal fade" id="verticalycentered" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <div class="card">
                <div class="card-body">
                  <h5 class="card-title">Reply</h5>

                  <!-- Floating Labels Form -->

                  <!-- Reply section -->


                  <form class="row g-3" action="php/reply.php" method="POST">
                    <div class="col-md-12">
                      <div class="form-floating">
                        <input type="hidden" name="comid" class="form-control" id="complaintid" placeholder="Your Name">

                      </div>
                    </div>

                    <div class="col-12">
                      <div class="form-floating">
                        <textarea class="form-control" name="reply" id="reply" style=" height: 100px;"></textarea>
                        <label for="floatingTextarea">Reply</label>
                      </div>
                    </div>

                    <div class="text-center">
                      <button type="submit" class="btn btn-primary">Submit</button>
                      <button type="reset" class="btn btn-secondary">Reset</button>
                    </div>
                  </form><!-- End floating Labels Form -->
                </div>
              </div>
            </div><!-- End Vertically centered Modal-->
          </div>
        </div>
      </div>

      <div class="modal fade" id="verticalycentered2" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title"><b>Event Instructions</b></h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-body">
             
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div><!-- End Vertically centered Modal-->


</main><!-- End #main -->

<script>
  

  function passdes(valuee) {
    // alert(valuee)
    document.getElementById("modal-body").innerHTML = valuee;
  }
</script>


<?php

echo "Student :";
echo $email;

?>




</div>
</section>

</main><!-- End #main -->

<?php


require 'footer.html';

?>
