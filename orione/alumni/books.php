<?php



require 'header.php';

?>

<main id="main" class="main">

    <div class="pagetitle">
      
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Alumni</li>
                <li class="breadcrumb-item active">Book management</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Book management</h5>

            <!-- Floating Labels Form -->
            <form class="row g-3" action="php/booksaction.php" method="POST"  enctype="multipart/form-data">



                <div class="col-md-6">
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <select class="form-select" id="cc" name="course" aria-label="State" required>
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
                            <label for="floatingstime">Course</label>
                        </div>
                    </div>
                </div>




                <div class="col-md-6">
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <select class="form-select" id="ss" name="sem" aria-label="State" required>
                                <option selected disabled>Select Semester</option>

                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5</option>
                                <option>6</option>

                            </select>
                            <label for="floatingstime">Semester</label>
                        </div>
                    </div>
                </div>




                <div class="col-md-4">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="floatingPassword" name="sub" placeholder="Password" required>
                        <label for="floatingPassword">Subject</label>
                    </div>
                </div>


                <div class="col-md-4">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="floatingPassword" name="book" placeholder="Password" required>
                        <label for="floatingPassword">Book Name</label>
                    </div>
                </div>


                <div class="col-md-4">
                    <div class="form-floating">
                        <input type="file" class="form-control" id="image" placeholder="image" name="fileToUpload"
                            id="fileToUpload" accept="image/*" required>
                        <label for="floatingSelect">Add Image Of Book</label>
                    </div>
                </div>
                <h5 class="card-title">Contact Details</h5>

                <div class="col-md-6">
                    <label for="inputNanme4" class="form-label ">Your Name</label>
                    <input type="text" class="form-control" id="floatingPassword" name="name" required>
                </div>
                <div class="col-md-6">
                    <label for="inputAddress" class="form-label">Address</label>
                    <input type="text" class="form-control" id="inputAddress" name="address"  pattern="^[A-Z][a-zA-Z0-9\s\.,#-]+$" required>
                </div>
                <div class="col-6">
                    <label for="inputEmail4" class="form-label" name="email">Email</label>
                    <input type="email" class="form-control" id="inputEmail4" name="email" required>
                </div>
                <div class="col-6">
                    <label for="inputPassword4" class="form-label" name="ph">Phone No.</label>
                    <input type="text" class="form-control" id="inputPassword4"name="ph" pattern="[1-9]{1}[0-9]{9}" minlength="10"
                  maxlength="10" required>
                </div>


              <div></div>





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