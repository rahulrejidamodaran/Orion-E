<?php
include 'header.php';


?>

  <main id="main" class="main">

    <div class="pagetitle">
     
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Admin</a></li>
          <li class="breadcrumb-item active">Teacher Acadamic List</li>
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
                <h5 class="card-title">Teachers List</h5>


         
              <!-- Table with stripped rows -->
              <table class="table datatable">
                <thead>
                  <tr>
                    <th scope="col">Slno.</th>
                    <th scope="col">Course</th>
                    <th scope="col">Semester</th>
                    <th scope="col">Name</th>
                    <th scope="col">Department</th>
                    <th scope="col">Action</th>
                    
                  </tr>
                </thead>
                <tbody>
 
                <?php 
               $sql = "SELECT * FROM academic a, teacher t, course c WHERE t.email=a.th_email and a.course=c.course_id";

                $data=select_data($sql);

                $n=1;

                while ($row = mysqli_fetch_assoc($data)) {
                  
                  ?>
                  <tr>
                 <th scope='row'><?php echo $n++; ?></th>
                 <td><?php echo $row['course'] ?></td>
                 <td><?php echo $row['semester'] ?></td>
                 <td><?php echo $row['full_name'] ?></td>
                 <td> <?php echo $row['department'] ?></td>
                 
                 
                 <td>
                          <div class="btn-group">
                            <a href="editteacherlist.php?id=<?php echo $row['id'];?>" class="btn btn-info btn-sm" 
                             >Edit</a>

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
