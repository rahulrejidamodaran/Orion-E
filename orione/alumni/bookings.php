<?php
require 'header.php';

$email = $_SESSION['email'];
?>

<main id="main" class="main">

    <div class="pagetitle">
        
        <nav>
            <ol class="breadcrumb">
            <li class="breadcrumb-item active">Alumni</li>
                <li class="breadcrumb-item active">Bookings</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section dashboard">
        <div class="row">



            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        Booking list
                    </h5>



                    <!-- Table with stripped rows -->
                    <table class="table datatable">
                        <thead>
                            <tr>
                                <th  style="color:green"scope="col">Sl-no</th>
                                <th style="color:green" scope="col">Name</th>
                                <th style="color:green" scope="col">Course</th>
                                <th style="color:green" scope="col">Semester</th>

                                <th style="color:green" scope="col">Book Name</th>
                                <th style="color:green" scope="col">Subject</th>

                                <th style="color:green" scope="col">Action</th>

                            </tr>
                        </thead>
                        <tbody>

                            <?php

                            $sql = "SELECT * FROM `booking` bk,student s,book b WHERE bk.bookid=b.id   and s.email = bk.semail  and b.email='$email' and bk.status='1'";
                            //echo $sql;
                            

                            $data = select_data($sql);


                            $n = 1;

                            while ($row = mysqli_fetch_assoc($data)) {

                                ?>
                                <tr>
                                    <th scope='row'>
                                        <?php echo $n++; ?>
                                    </th>
                                    <td>
                                        <?php echo $row['full_name'] ?>
                                    </td>

                                    <td>
                                        <?php echo $row['course'] ?>
                                    </td>

                                    <td>
                                        <?php echo $row['semester'] ?>
                                    </td>
                                    <td><b>
                                            <h4>
                                                <?php echo $row['bookname'] ?>
                                            </h4>
                                        </b>
                                    </td>
                                    <td><b>
                                            <h4>
                                                <?php echo $row['subject'] ?>
                                            </h4>
                                        </b>
                                    </td>



                                    <td>

                                        <div class="btn-group">
                                            <a href="php/approvelistaction.php?id=<?php echo $row['id']; ?>&status=2"
                                                class="btn btn-success btn-sm">Accept</a>
                                            <a href="php/approvelistaction.php?id=<?php echo $row['id']; ?>&status=0&reject=3"
                                                class="btn btn-danger btn-sm">Reject</a>
                                        </div>
                                    </td>
                                </tr>


                                <?php $id = $row['id'] ?>

                                <?php
                            }
                            ?>

                        </tbody>
                    </table>
                    <!-- End Table with stripped rows -->

                </div>
            </div>


        </div>



        <div class="row">

            <div class="pagetitle">
                <h1><b>Booked list</b></h1>
            </div>
<div></div>
            <div class="row">

                <?php
              $sql=" SELECT * FROM book b,booking bk WHERE b.email='$email' and b.id=bk.bookid and bk.status ='2' and b.status='2'";

                $data = select_data($sql);

                while ($row = mysqli_fetch_assoc($data)) {

                    ?>
                    <div class="col-md-4">

                        <div class="card">
                        

                            <img src="../uploads/books/book_<?php echo $row['bookid'] ?>.jpg" class="card-img-top" alt="..."
                                hieght="100">
                            <div class="card-body">
                                <h5 class="card-title" style="padding-bottom:0px;text-transform:capitalize;"><i
                                        class="bi bi-book"></i>
                                    <?php echo $row['bookname'] ?>
                                </h5>

                                <p style="text-transform:capitalize;margin-bottom:8px;"><i class="bi bi-list"></i> <b>
                                        <?php echo $row['subject'] ?>
                                    </b></p>
                                <p class="card-text" style="text-transform:capitalize;margin-bottom:8px;"><i
                                        class="bi bi-file-text"></i>
                                    <b>
                                        <?php echo $row['course'] ?>
                                    </b>
                                </p>
                                <p class="card-text" style="text-transform:capitalize;margin-bottom:8px;"><i
                                        class="bi bi-file-text"></i>
                                    <b>
                                        <?php echo $row['semester'] ?>
                                    </b>
                                </p>


                                <div class="btn-group col-lg-4">
                                    <a href="bookedstudentdetails.php?id=<?php echo $row['id']; ?>"
                                        class="btn btn-success btn-sm">Info</a>
                                </div>


                            </div>

                        </div>

                    </div>

                    <?php
                }
                ?>

            </div>




        </div>

    </section>




</main><!-- End #main -->






</div>
</section>

</main><!-- End #main -->

<?php


require 'footer.html';

?>