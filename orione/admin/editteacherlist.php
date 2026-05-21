<?php
require 'header.php';

session_start();

$id=$_GET['id'];

$_SESSION['id']=$id;

//echo "$_SESSION[id]";

$sql2="select * from academic where id='$id'";

$data=select_data($sql2);

$row3=mysqli_fetch_assoc($data);

// echo $sql2;
?>

<main id="main" class="main">

    <div class="pagetitle">
       
        <nav>
         
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item">Academic Management</li>
                <li class="breadcrumb-item active">Edit Teacher Managment</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Teacher Managment</h5>

            <!-- Floating Labels Form -->
            <form class="row g-3" action="php/editaction.php" method="POST">



                <div class="col-md-6">
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <select class="form-select" id="cc" name="course" aria-label="State">
                                <option selected disabled>Select Course</option>

                                <?php
                                $sql = "SELECT * FROM course";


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

                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="6">6</option>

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
                    
                        <button type="submit"  class="btn btn-primary" name="submit">Submit</button>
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

<script>
    // alert("hi");

    
    document.getElementById("ss").value = "<?php echo $row3['semester'] ?>";
    document.getElementById("tt").value = "<?php echo $row3['th_email'] ?>";
    document.getElementById("cc").value = "<?php echo $row3['course'] ?>";

</script>
<?php



require 'footer.html';

?>