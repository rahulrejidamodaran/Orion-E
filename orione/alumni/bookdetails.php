<?php
require 'header.php';

$email = $_SESSION['email'];
$id=$_GET['id'];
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
                                   Book Details
                                </h5>



                                <!-- Table with stripped rows -->
                                <table class="table datatable">
                                    <thead>
                                        <tr>
                                            
                                            
                                            <th style="color:green";scope="col">Course</th>
                                            <th style="color:green";scope="col">Semester</th>
                                            <th style="color:green";scope="col">Subject</th>
                                            <th style="color:green";scope="col">Bookname</th>
                                            <th style="color:green";scope="col">Name</th>
                                            <th style="color:green";scope="col">Address</th>
                                            <th style="color:green";scope="col">Email</th>
                                            <th style="color:green";scope="col">Phone no.</th>


                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php

                                        //date_default_timezone_set('Asia/Kolkata');
                                        //$date = date("Y-m-d");
                                        $sql = "SELECT * FROM book b, course c WHERE b.id='$id' and b.course=c.course_id";
                                        //echo $sql;


                                        $data = select_data($sql);

                                        $n = 1;

                                        $row = mysqli_fetch_assoc($data)
                                          
                                            ?>

                                             <!-- Card with titles, buttons, and links -->
          <div class="card">
            <div class="card-body">
            <img src="../uploads/books/book_<?php echo $row['id'] ?>.jpg" class="img-fluid rounded-start" alt="...">
              <h5 class="card-title"><?php echo $row['bookname'] ?></h5>
             <!-- <h6 class="card-subtitle mb-2 text-muted">Card subtitle</h6>-->
             
             <!--<p class="card-text"><a href="upcomingevent.php" class="btn btn-primary">< Back</a></p>
              <a href="#" class="card-link">Active Event</a>
              <a href="#" class="card-link">Completed events</a>-->
            </div>
          </div><!-- End Card with titles, buttons, and links -->

                                              <!-- Card with an image on left ->
                  <div class="card mb-3">
            <div class="row g-0">
              <div class="col-md-4">
                <img src="../uploads/events/event_<?php echo $row['eventid'] ?>.jpg" class="img-fluid rounded-start" alt="...">
              </div>
              <div class="col-md-8">
                <div class="card-body">
                  <h5 class="card-title"><?php echo $row['title'] ?></h5>
                  
                </div>
              </div>
            </div>
          </div><!- End Card with an image on left -->
   
                                            <tr>
                                                
                                             
                                                <td style="color:#012970"><b>

                                                    <?php echo $row['course'] ?></b>
                                                </td>
                                                <td style="color:#012970"><b>
                                                    <?php echo $row['semester'] ?></b>
                                                </td>
                                                <td style="color:#012970"><b>
                                                    <?php echo $row['subject'] ?></b>
                                                </td>
                                                <td style="color:#012970"><b>
                                                    <?php echo $row['bookname'] ?></b>
                                                </td>
                                                <td style="color:#FF0000;"><b>
                                                    <?php echo $row['name'] ?></b>
                                                </td>
                                                
                                                <td style="color:#FF0000;"><b>
                                                <?php echo $row['address'] ?></b>
                         
                        </td>
                                                <td style="color:#FF0000;"><b>
                                                    <?php echo $row['bemail'] ?></b>
                                                </td>
                                                <td style="color:#FF0000;"><b>
                                                    <?php echo $row['bphone'] ?></b>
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
