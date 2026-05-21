<?php
require 'header.php';

$email = $_SESSION['email'];
$id=$_GET['id'];

?>

<main id="main" class="main">

    <div class="pagetitle">
       
        <nav>
            <ol class="breadcrumb">
               
                <li class="breadcrumb-item active">Student</li>
                <li class="breadcrumb-item active">Book Management</li>
            </ol>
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
                                            
                                            
                                           <!-- <th scope="col">Course</th>
                                            <th scope="col">Semester</th>
                                            <th scope="col">Subject</th>
                                            <th scope="col">Bookname</th>-->
                                            <th style="color:green;"scope="col">Name</th>
                                            <th style="color:green;"scope="col">Address</th>
                                            <th style="color:green;"scope="col">Email</th>
                                            <th style="color:green;"scope="col">Phone no.</th>



                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php

                                        $sql = "SELECT * FROM book b, course c where b.id='$id' and b.course=c.course_id" ;
                                       


                                        $data = select_data($sql);

                                        $n = 1;

                                        $row = mysqli_fetch_assoc($data)
                                          
                                            ?>

                                             <!-- Card with titles, buttons, and links -->
          <div class="card">
            <div class="card-body">
            <img src="../uploads/books/book_<?php echo $row['id'] ?>.jpg" class="img-fluid rounded-start" alt="...">
              <h5 class="card-title"><a style="color:red";>BOOK NAME </a> : <?php echo $row['bookname'] ?></h5>
               <h5 class="card-title"><a style="color:red";>SUBJECT </a> : <?php echo $row['subject'] ?></h5>
               <h5 class="card-title"><a style="color:red";>COURSE </a> : <?php echo $row['course'] ?></h5>
               <h5 class="card-title"><a style="color:red";>SEMESTER </a> : <?php echo $row['semester'] ?></h5>
             <!-- <h6 class="card-subtitle mb-2 text-muted">Card subtitle</h6>-->
             
             <!--<p class="card-text"><a href="upcomingevent.php" class="btn btn-primary">< Back</a></p>
              <a href="#" class="card-link">Active Event</a>
              <a href="#" class="card-link">Completed events</a>-->
            </div>
          </div><!-- End Card with titles, buttons, and links -->

                                              <!-- Card with an image on left ->
          
   
                                            <tr>-->
                                                
                                             
                                                <td style="color:#012970;">
                                                    <?php echo $row['name'] ?>
                                                </td>
                                                
                                                <td style="color:#012970;">
                                                <?php echo $row['address'] ?>:
                         
                                               </td>

                                                <td style="color:#012970;">
                                                    <?php echo $row['bemail'] ?>
                                                </td>
                                                <td style="color:#012970;">
                                                    <?php echo $row['bphone'] ?>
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
         


</main><!-- End #main -->






</div>
</section>

</main><!-- End #main -->

<?php


require 'footer.html';

?>
