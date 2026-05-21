<?php
require 'header.php';

$email = $_SESSION['email'];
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


      
        <h5 class="card-title">
          My bookings
        </h5>


              <?php

              $sql = "SELECT * FROM book b,course c  where id  in (SELECT bookid FROM `booking` where semail='$email' and status='1')  and b.course=c.course_id";
              // echo $sql;
              $data = select_data($sql);
              $n = 1;
              while ($row = mysqli_fetch_assoc($data)) {

                ?>



         <div class="col-md-4">

          <!-- Card with an image on top -->
          <div class="card">
            
              <img src="../uploads/books/book_<?php echo $row['id'] ?>.jpg" class="card-img-top" alt="..." hieght="100">
              <div class="card-body">
                <h5 class="card-title" style="padding-bottom:0px;text-transform:capitalize;"><i class="bi bi-book"></i>
                  <?php echo $row['bookname'] ?>
                </h5>

                <p style="text-transform:capitalize;margin-bottom:8px;"><i class="bi bi-list"></i> <b>
                    <?php echo $row['subject'] ?>
                  </b></p>
                <p class="card-text" style="text-transform:capitalize;margin-bottom:8px;"><i class="bi bi-file-text"></i>
                  <b>
                    <?php echo $row['course'] ?>
                  </b></p>
                <p class="card-text" style="text-transform:capitalize;margin-bottom:8px;"><i class="bi bi-file-text"></i>
                  <b>
                    <?php echo $row['semester'] ?>
                  </b></p>


                <div class="btn-group col-lg-4">
                  <a href="bookedbookdetails.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">Info</a>
                </div>


              </div>
            </div>
          </div><!-- End Card with an image on top -->


     


              <?php
            }
            ?>

      

      </div>
    </div>
  

        <h5 class="card-title">  
          Booking Accepted
        </h5>

        <?php
        $sql = "SELECT * from book b where b.status=2 and b.id in (select bk.bookid from booking bk where bk.semail='$email')";

       


        $data = select_data($sql);



        while ($row = mysqli_fetch_assoc($data)) {

          ?>

<div class="row">
<div class="col-md-4">

<!-- Card with an image on top -->
<div  class="card ">


  
    <img src="../uploads/books/book_<?php echo $row['id'] ?>.jpg" class="img-fluid rounded-start" alt="...">
</div>

    <div class="card-body">
      <h5 class="card-title" style="padding-bottom:0px;text-transform:capitalize;"><i class="bi bi-book"></i>
        <?php echo $row['bookname'] ?>
      </h5>

      <p style="text-transform:capitalize;margin-bottom:8px;"><i class="bi bi-list"></i> <b>
          <?php echo $row['subject'] ?>
        </b></p>
      <p class="card-text" style="text-transform:capitalize;margin-bottom:8px;"><i class="bi bi-file-text"></i>
        <b>
          <?php echo $row['course'] ?>
        </b></p>
      <p class="card-text" style="text-transform:capitalize;margin-bottom:8px;"><i class="bi bi-file-text"></i>
        <b>
          <?php echo $row['semester'] ?>
        </b></p>


      <div class="btn-group col-lg-4">
        <a href="bookedbookdetails.php?id=<?php echo $row['id']; ?>" class="btn btn-success">Info</a>
      </div>
    </div>

    </div>
  </div>
</div><!-- End Card with an image on top -->





          <?php
        }
        ?>







</div>
</section>

</main><!-- End #main -->

<?php



require 'footer.html';

?>