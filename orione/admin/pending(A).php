<?php
include 'header.php';

$email=$_SESSION['email'];
?>

  <main id="main" class="main">

    <div class="pagetitle">
      
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Admin</a></li>
          <li class="breadcrumb-item active">Alumni Pending List</li>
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
                <h5 class="card-title">Pending List</h5>


         
              <!-- Table with stripped rows -->
              <table class="table datatable">
                <thead>
                  <tr>
                    <th   style="color:green";scope="col">Slno.</th>
                    <th   style="color:green";scope="col">Full Name</th>
                    <th   style="color:green";scope="col">Address</th>
                    <th  style="color:green";scope="col">Gender</th>
                   <!-- <th scope="col">Dob</th>-->
                    <th  style="color:green";scope="col">Age</th>
                    <th  style="color:green";scope="col">Email</th>
                    <th  style="color:green";scope="col">Phone</th>
                    <th  style="color:green";scope="col">Year</th>
                    <th  style="color:green";scope="col">Course</th>
                    <th  style="color:green";scope="col">Action</th>
                    
                  </tr>
                </thead>
                <tbody>
 
                <?php 
               $sql = "SELECT * FROM alumni a, course c WHERE a. email IN (SELECT email FROM `login` WHERE status = 0) and a.course=c.course_id";



                $data=select_data($sql);

                $n=1;

                while ($row = mysqli_fetch_assoc($data)) {
                  
                  ?>
                  <tr>
                 <th scope='row'><?php echo $n++; ?></th>
                 <td><?php echo $row['full_name'] ?></td>
                 <td><?php echo $row['address'] ?></td>
                 <td><?php echo $row['gender'] ?></td>
                 
                 <td><?php echo $row['age'] ?></td>
                 <td> <?php echo $row['email'] ?></td>
                 <td><?php echo $row['ph'] ?></td>
                 <td> <?php echo $row['year']  ?></td>
                 <td> <?php echo $row['course'] ?></td>
                 <td>

                 <div class="btn-group">
                  <a href="php/verifyalumni.php?email=<?php echo $row['email'];?>&status=1"class="btn btn-success btn-sm">Accept</a>
                  <a href="php/verifyalumni.php?email=<?php echo $row['email'];?>&status=-1"class="btn btn-danger btn-sm">Reject</a>
                </div>
                </td>
                 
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
