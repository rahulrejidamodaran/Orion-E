<?php



require 'header.php';

?>

<main id="main" class="main">

    <div class="pagetitle">
        
        <nav>
            <ol class="breadcrumb">
            <li class="breadcrumb-item">Teacher</li>
             
                <li class="breadcrumb-item">Class Room Management</li>
              
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Create Class Room</h5>

            <!-- Floating Labels Form -->
            <form class="row g-3" action="php/classroomaction.php"method="POST">



                <div class="col-md-7">
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <select class="form-select" id="cc" name="course" aria-label="State">
                                <option selected disabled>Select Course</option>

                                <?php
                                $sql = "SELECT * FROM academic a,course c where th_email='$email' and a.course=c.course_id ";


                                $data = select_data($sql);



                                while ($row = mysqli_fetch_assoc($data)) {

                                    ?>
                                    <option value="<?php echo $row['id']; ?>">
                                          S<?php echo $row['semester']; ?>
                                      
                                        <?php echo $row['course']; ?> 
                                        
                                    </option>
                                   
                                    <?php
                                }
                                ?>

                            </select>
                            <label for="floatingstime">Selecting Course</label>
                        </div>
                    </div>
                </div>




              

                <div class="col-md-7">
                    <div class="form-floating mb-8">Subject Name

                        <input type="text" name="subname" class="form-select" aria-label="State" >
        
                    </div>
                </div>
            



                <div class="col-md-6">
                    <div class="text-center btn-group mt-0 col-md-2 p-2 offset-5">
                        <button type="submit" class="btn btn-success" name="submit">Submit</button>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                    </div>
                </div>
                        




            </form><!-- End floating Labels Form -->

        </div>
    </div>

    </div>
    </div>
    </section>

</main><!-- End #main -->

<?php



require 'footer.html';

?>