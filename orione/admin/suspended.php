<?php
include 'header.php';

$email=$_SESSION['email'];
?>

  <main id="main" class="main">

    <div class="pagetitle">
      
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Admin</a></li>
          <li class="breadcrumb-item active">Suspended Student List</li>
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
                <h5 class="card-title">Suspended List</h5>


         
              <!-- Table with stripped rows -->
              <table class="table datatable">
                <thead>
                  <tr>
                  <th style="color:green"; scope="col">Slno.</th>
                    <th style="color:green"; scope="col">Full Name</th>
                    
                    <th style="color:green"; scope="col">Gender</th>
                    
                    <th style="color:green"; scope="col">Email</th>
                    <th style="color:green"; scope="col">phone</th>
                    <th style="color:green"; scope="col">Course</th>
                    <th style="color:green"; scope="col">Semester</th>
                    <th style="color:green"; scope="col">Admission.no</th>
                    <th style="color:green"; scope="col">Action</th>
                    
                    
                  </tr>
                </thead>
                <tbody>
 
                <?php 
               $sql = "SELECT * FROM student s, course c WHERE s.course=c.course_id and s.email IN (SELECT email FROM `login` WHERE status = -2)";


                $data=select_data($sql);

                $n=1;

                while ($row = mysqli_fetch_assoc($data)) {
                  
                  ?>
                  <tr>
                 <th scope='row'><?php echo $n++; ?></th>
                 <td><?php echo $row['full_name'] ?></td>
                 
                 <td><?php echo $row['gender'] ?></td>
                
                 <td> <?php echo $row['email'] ?></td>
                 <td><?php echo $row['phone'] ?></td>
                 <td> <?php echo $row['course']  ?></td>
                 <td> <?php echo $row['semester'] ?></td>
                 <td><b><?php echo $row['admno'] ?></b></td>
                 
                 <td>
                 <div class="btn-group">
                  <a href="php/active.php?email=<?php echo $row['email'];?>"class="btn btn-warning btn-sm"><h style="color:white">Active<h></a>
                  <td>
                 
                 </tr>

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

      echo "admin :";
      echo $email;

      ?>




      </div>
    </section>

  </main><!-- End #main -->

  <?php 

include 'footer.html';

?>
