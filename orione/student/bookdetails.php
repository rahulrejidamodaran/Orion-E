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
                                   BOOK DETAILS
                                </h5>



                                <!-- Table with stripped rows -->
                                <table class="table datatable">
                                    <thead>
                                        <tr>
                                            
                                        
                                            <th style="color:green" scope="col">Name</th>
                                            <th style="color:green"scope="col">Address</th>
                                            <th style="color:green"scope="col">Email</th>
                                            <th style="color:green"scope="col">Phone no.</th>



                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php

                                        $sql = "SELECT * FROM book b, course c WHERE b.status='0' and b.id='$id' and b.course=c.course_id";
                                        


                                        $data = select_data($sql);

                                        $n = 1;

                                        $row = mysqli_fetch_assoc($data)
                                          
                                            ?>

                                             <!-- Card with titles, buttons, and links -->
          <div class="card">
            <div class="card-body">
            <img src="../uploads/books/book_<?php echo $row['id'] ?>.jpg" class="img-fluid rounded-start" alt="...">
              <h5 class="card-title"><a style="color:red";>BOOK NAME </a> :<b> <?php echo $row['bookname'] ?></b></h5>
               <h5 class="card-title"><a style="color:red";>SUBJECT </a>  : <b><?php echo $row['subject'] ?></b></h5>
               <h5 class="card-title"><a style="color:red";>COURSE </a>   : <b><?php echo $row['course'] ?></b></h5>
               <h5 class="card-title"><a style="color:red";>SEMESTER </a> : <b><?php echo $row['semester'] ?></b></h5>
            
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
                                <td style="text-align: right;">
  <div class="btn-group">
    <a href="php/bookaction.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Book Now</a>
  </div>
</td>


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
