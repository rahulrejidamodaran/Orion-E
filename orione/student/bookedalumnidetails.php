<?php
require 'header.php';

$email = $_SESSION['email'];
$id = $_GET['id'];
?>

<main id="main" class="main">

    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.html">Home</a></li>
                <li class="breadcrumb-item active">Sudent</li>
                <li class="breadcrumb-item active">Book Management</li>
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
                                    Book Details
                                </h5>



                                <!-- Table with stripped rows -->
                                <table class="table datatable">
                                    <thead>
                                        <tr>


                                            <!-- <th scope="col">Course</th>
                                            <th scope="col">Semester</th>
                                            <th scope="col">Subject</th>
                                            <th scope="col">Bookname</th>-->
                                            <th scope="col">Name</th>
                                            <th scope="col">Address</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Phone no.</th>




                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php
                                        echo $id;

                                        $sql = "SELECT * FROM book b, course c  WHERE id='$id' and b.course=c.course_id ";
                                        echo $sql;


                                        $data = select_data($sql);

                                        $n = 1;

                                        $row = mysqli_fetch_assoc($data)

                                            ?>

                                        <!-- Card with titles, buttons, and links -->
                                        <div class="card">
                                            <div class="card-body">
                                                <img src="../uploads/books/book_<?php echo $row['id'] ?>.jpg"
                                                    class="img-fluid rounded-start" alt="...">
                                                <h5 class="card-title"><a style="color:green" ;>BOOK NAME </a> :
                                                    <?php echo $row['bookname'] ?>
                                                </h5>
                                                <h5 class="card-title"><a style="color:green" ;>SUBJECT </a> :
                                                    <?php echo $row['subject'] ?>
                                                </h5>
                                                <h5 class="card-title"><a style="color:green" ;>COURSE </a> :
                                                    <?php echo $row['course'] ?>
                                                </h5>
                                                <h5 class="card-title"><a style="color:green" ;>SEMESTER </a> :
                                                    <?php echo $row['semester'] ?>
                                                </h5>
                                                <!-- <h6 class="card-subtitle mb-2 text-muted">Card subtitle</h6>-->

                                                <!--<p class="card-text"><a href="upcomingevent.php" class="btn btn-primary">< Back</a></p>
              <a href="#" class="card-link">Active Event</a>
              <a href="#" class="card-link">Completed events</a>-->
                                            </div>
                                        </div><!-- End Card with titles, buttons, and links -->

                                        <!-- Card with an image on left ->
          
   
                                            <tr>-->




                                        <td>
                                            <?php echo $row['name'] ?>
                                        </td>

                                        <td>
                                            <?php echo $row['address'] ?>:

                                        </td>
                                        <td>
                                            <?php echo $row['bemail'] ?>
                                        </td>
                                        <td>
                                            <?php echo $row['bphone'] ?>
                                        </td>

                                        </tr>

                                        <?php

                                        ?>

                                    </tbody>


                                </table>



                                <!-- End Table with stripped rows -->

                            </div>
                        </div>

                    </div>



</main><!-- End #main -->


<?php

echo "Alumni :";
echo $email;

?>




</div>
</section>

</main><!-- End #main -->

<?php


require 'footer.html';

?>