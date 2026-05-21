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
                                            
                                            
                                           
                                            <th style="color:green"; scope="col">Name</th>
                                            <th  style="color:green";scope="col">Address</th>
                                            <th  style="color:green";scope="col">Email</th>
                                            <th  style="color:green";scope="col">Phone no.</th>
                                            <th  style="color:green";scope="col">Course</th>
                                            <th  style="color:green";scope="col">Semester</th>



                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php
                                       // echo $id;

                                        $sql = "SELECT *,  cb.course AS book_course_name, cs.course AS student_course_name
                                        FROM booking bk
                                        INNER JOIN book b ON bk.bookid = b.id
                                        INNER JOIN course cb ON b.course = cb.course_id
                                        INNER JOIN student s ON bk.semail = s.email
                                        INNER JOIN course cs ON s.course = cs.course_id
                                        WHERE bk.id='$id'";
                                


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
              <h5 class="card-title"><a style="color:red";>COURSE </a> : <?php echo $row['book_course_name']?></h5>
               <h5 class="card-title"><a style="color:red";>SEMESTER </a> : <?php echo $row['semester'] ?></h5>
               
             <!-- <h6 class="card-subtitle mb-2 text-muted">Card subtitle</h6>-->
             
             <!--<p class="card-text"><a href="upcomingevent.php" class="btn btn-primary">< Back</a></p>
              <a href="#" class="card-link">Active Event</a>
              <a href="#" class="card-link">Completed events</a>-->
            </div>
          </div><!-- End Card with titles, buttons, and links -->

                                              <!-- Card with an image on left ->
          
   
                                            <tr>-->
                                                
                                               

                                                
                                                <td><b>
                                                    <?php echo $row['full_name'] ?><b>
                                                </td>
                                                
                                                <td>
                                                <?php echo $row['address'] ?>:
                         
                        </td>
                                                <td>
                                                    <?php echo $row['email'] ?>
                                                </td>
                                                <td>
                                                    <?php echo $row['phone'] ?>
                                                </td>
                                                 <td>

                                                    <?php echo $row['student_course_name'] ?>
                                                </td>
                                                 <td>

                                                    <?php echo $row['semester'] ?>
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


<?php

echo "Alumni :";
echo $email;

?>




</div>
</section>

</main><!-- End #main -->

<?php


require 'footer.html';

?>
