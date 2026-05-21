<?php



require 'header.php';

?>

<main id="main" class="main">

    <div class="pagetitle">
       
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Admin</a></li>
                <li class="breadcrumb-item">Academic Management</li>
                <li class="breadcrumb-item active">Student Managment</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Student Managment</h5>

            <!-- Floating Labels Form -->
            <form class="row g-3" action="php/studentmanagementaction.php" method="POST">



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
                        <select class="form-select" id="tt" name="upgrade" aria-label="State">
                            <option selected disabled>Upgrade To</option>

                           
                            <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5</option>
                                <option>6</option>
                                <option>*Alumni</option>
                               <!--<b> <option>Alumni</option></b>-->







                        </select>
                        <label for="floatingSelect">Promote</label>
                    </div>
                    <div class="text-center btn-group mt-0 col-md-2 p-2 offset-5">
                        <button type="submit" class="btn btn-success" name="submit">Upgrade</button>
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