<?php



require 'header.php';

?>

<main id="main" class="main">

    <div class="pagetitle">
       
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Admin</a></li>
                <li class="breadcrumb-item">Academic Management</li>
                <li class="breadcrumb-item active">Teacher Managment</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Teacher Academic Managment</h5>

            <!-- Floating Labels Form -->
            <form class="row g-3" action="php/teachermanagementaction.php" method="POST">



                <div class="col-md-6">
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <select class="form-select" id="cc" name="course" aria-label="State">
                                <option selected disabled>Select Course</option>

                                <?php
                                $sql = "SELECT * FROM `course`";


                                $data = select_data($sql);



                                while ($row = mysqli_fetch_assoc($data)) {

                                    ?>
                                    <option value="<?php echo $row['course_id']; ?>">
                                        <?php echo $row['course']; ?>
                                    </option>

                                    <?php
                                }
                                ?>

                            </select>
                            <label for="floatingstime">Starting Course</label>
                        </div>
                    </div>
                </div>




                <div class="col-md-6">
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <select class="form-select" id="ss" name="sem" aria-label="State">
                                <option selected disabled>Select Semester</option>

                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5</option>
                                <option>6</option>

                            </select>
                            <label for="floatingstime">Starting Semester</label>
                        </div>
                    </div>
                </div>






                <div class="col-md-12">
                    <div class="form-floating mb-3">
                        <select class="form-select" id="tt" name="teacher" aria-label="State">
                            <option selected disabled>Assign Teacher</option>

                            <?php
                            $sql = "SELECT * FROM teacher t,login l where l.status=1 and t.email=l.email";


                            $data = select_data($sql);
                            $n = 0;



                            while ($row = mysqli_fetch_assoc($data)) {

                                ?>
                                <option value="<?php echo $row['email']; ?>">
                                    <?php echo $row['full_name']; ?> (
                                    <?php echo $row['department']; ?>)
                                </option>

                                <?php
                            }
                            ?>






                        </select>
                        <label for="floatingSelect">Selecting Teacher</label>
                    </div>
                    <div class="text-center btn-group mt-0 col-md-2 p-2 offset-5">
                        <button type="submit" class="btn btn-success" name="submit">Submit</button>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                    </div>
                </div>




            </form><!-- End floating Labels Form -->

        </div>
    </div>

    
    <div class="card">
            <div class="card-body">
                <h5 class="card-title">Teachers Academic List</h5>


         
              <!-- Table with stripped rows -->
              <table class="table datatable">
                <thead>
                  <tr>
                    <th  style="color:green"; scope="col">Slno.</th>
                    <th   style="color:green";scope="col">Course</th>
                    <th  style="color:green";scope="col">Semester</th>
                    <th  style="color:green";scope="col">Name</th>
                    <th  style="color:green";scope="col">Department</th>
                    <th  style="color:green";scope="col">Action</th>
                    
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



require 'footer.html';

?>