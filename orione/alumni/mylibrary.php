<?php
require 'header.php';

$email=$_SESSION['email'];
?>

  <main id="main" class="main">

    <div class="pagetitle">
      
      <nav>
        <ol class="breadcrumb">
        <li class="breadcrumb-item active">Alumni</li>
          <li class="breadcrumb-item active">My Library</li>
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
     My library
            </h5>


         
              <!-- Table with stripped rows ->
              <table class="table datatable">
                <thead>
                  <tr>
                    <th scope="col">Sl no</th>
                   
                    <th scope="col">Event Name</th>
                    <th scope="col">Venue</th>
                    <th scope="col">Date</th>
                    <th scope="col">Starting Time</th>
                    <th scope="col">Ending Time</th>
                    <th scope="col">Instructions</th>
                    <th scope="col">Coordinator</th>
                    
                   <!- <th scope="col">Action</th>-->
                    
                  </tr>
                </thead>
                <tbody>
 
                <?php 

           
             //  date_default_timezone_set('Asia/Kolkata');
               //$date = date("Y-m-d"); 
               $sql = "SELECT * FROM book b,course c WHERE b.email='$email' and b.status='0' and b.course=c.course_id";
              


                $data=select_data($sql);

                $n=1;

                while ($row = mysqli_fetch_assoc($data)) {
                  
                  ?>


              
        <!--  <tr>
                 <th scope='row'><?php echo $n++; ?></th>
                
                 <td> <?php echo $row['course'] ?></td>
                 <td><?php echo $row['senester'] ?></td>
                 <td><?php echo $row['subject']?></td>
                 <td> <?php echo $row['bookname']  ?></td>
                
                 <td> <button type="button" class="btn btn-primary btn-sm"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        title="<?php echo $row['instructions'] ?>">
                                                        View Instructions
                 </button> </td>
                 <td> <?php echo $row['coordinator'] ?></td>-->



                  <!-- Card with an image on left -->   <div class="icon">
        
                  <div class="card mb-3">
            <div class="row g-0">
              <div class="col-md-4">
                <img src="../uploads/books/book_<?php echo $row['id'] ?>.jpg" class="img-fluid rounded-start" alt="...">
              </div>
              <div class="col-md-3">
                <div class="card-body">
                 <!-- <h3 class="card-title"><?php //echo $row['title'] ?></h3>-->

                  <h5 class="card-title" style="padding-bottom:0px;text-transform:capitalize;"><?php echo $row['bookname'] ?></h5>
              <p class="card-text" style="font-size:80%;text-transform:capitalize;text-align:justify;margin-bottom:8px;"></p>
                
              <p style="text-transform:capitalize;margin-bottom:8px;"><i class="bi bi-file-text"></i> Subject : <b><?php echo $row['subject'] ?></b></p>

              <p style="text-transform:capitalize;"> <i class="bi bi-briefcase"></i>  Course : <b><?php echo $row['course'] ?></b></p>
              <p style="text-transform:capitalize;"> <i class="bi bi-clipboard-check"></i>  Semester : <b><?php echo $row['semester'] ?></b></p>
                
              <div class="btn-group col-lg-4">
                        <a href="bookdetails.php?id=<?php echo $row['id'];?>" class="btn btn-danger">Info</a>
                      </div>
               
                 
                  
                </div>
              </div>
            </div>
          </div><!-- End Card with an image on left -->
   



                  <?php
                  }
                  ?>
                 
                </tbody>
              </table>
              <!-- End Table with stripped rows -->

            </div>
          </div>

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
