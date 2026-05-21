<?php

include 'header.php';
$email = $_SESSION['email'];
$cid = $_GET['cid'];
?>



<main id="main" class="main">

    <div class="pagetitle">
        
        <nav>
           
        </nav>
    </div><!-- End Page Title -->

    <section class="section dashboard">
        <div class="row">
            <div class="col-md-9">

                <!-- Default Card -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Create Announcement</h5>
                        <form action="php/announcement.php" enctype="multipart/form-data" method="POST">

                            <div class="row mb-3">
                                <label for="inputEmail3" class="col-sm-2 col-form-label"> <b style="color:green";>Title</b></label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="inputText" name="title">
                                </div>
                            </div>

                           
                          
                                <div class="col-sm-10">
                                    <input type="hidden" class="form-control" id="inputText" name="cid" value="<?php echo $cid; ?>">
                                </div>
                            


                            <div class="row mb-3">
                                <label for="inputEmail3" class="col-sm-2 col-form-label"> <b style="color:green";>Description</b></label>
                                <div class="col-sm-10">
                                    <textarea name="des" class="form-control" id="" cols="30" rows="5"></textarea>
                                </div>
                            </div>



                            <div class="row mb-3">
                                <label for="file" class="col-sm-2 col-form-label"> <b style="color:green";>Documents</b></label>
                                <div class="col-sm-10">
                                    <input type="file" class="form-control" name="fileToUpload" accept="image/*"
                                        required>
                                </div>
                            </div>


                            <div class="col-md-11">
                                <div class="text-center btn-group mt-0 col-md-2 p-2 offset-5">
                                    <button type="submit" class="btn btn-success" name="submit">Submit</button>
                                    <button type="reset" class="btn btn-secondary">Reset</button>
                                </div>
                            </div>




                        </form>
                    </div>
                </div><!-- End Default Card -->

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Announcements</h5>
                        <?php
                        $sql = "SELECT * FROM announcement where th_email='$email'";
                       // echo $sql;
                        $data = select_data($sql);
                        $n = 1;
                        while ($row = mysqli_fetch_array($data)) {

                            ?>

                          
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingThree">
                                    <button class="accordion-button collapsed" style="text-transform:capitalize;" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapse<?php echo $row['id']; ?>" aria-expanded="false"
                                        aria-controls="flush-collapseThree">
                                      <b style="color:red";>  <?php echo $row['title']; ?></b>
                                    </button>
                                </h2>
                                <div id="flush-collapse<?php echo $row['id']; ?>" class="accordion-collapse collapse"
                                    aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body row">
                                        <div class="col-md-8"><p> <?php echo $row['des']; ?></p></div>
                                        <div class="col-md-4"><a href="<?php echo $row['img']; ?>" class="btn btn-danger">Download</a></div>
                                        <div class="col-md-12"> <b><?php echo $row['time']; ?></b></div>
                                       
                                   
                                </div>
                                </div>
                            </div>



                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
            <div class="col-md-3">

                <!-- Default Card -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"> <b style="color:green";>Students List</b></h5>
                        <?php
                        $sql = "SELECT * FROM academic a, student s,course c where a.th_email='$email' and a.course=s.course and a.semester=s.semester and s.course=c.course_id";
                       // echo $sql;
                        $data = select_data($sql);
                        while ($row = mysqli_fetch_array($data)) {

                            ?>
                            <br>


                            <div class="row">
                                <div class="col-md-3">
                                    <img height="45px" src="../uploads/profile/<?php echo $row['img']; ?>" alt=""
                                        class="rounded-circle">
                                </div>
                                <div class="col-md-7" style="padding-left:0px !important;">
                                    <p class="card-text" style="font-weight:600;color:#012970;margin-bottom:1px;">
                                        <?php echo $row["full_name"]; ?>
                                    </p>
                                    <p class="card-text" style="font-size:80%;">S
                                        <?php echo $row["semester"]; ?>
                                        <?php echo $row["course"]; ?>
                                    </p>
                                </div>
                              
                            </div>
                        <?php } ?>
                    </div>
                </div><!-- End Default Card -->

            </div>









        </div>
    </section>

</main><!-- End #main -->


<?php

include 'footer.html';

?>