<?php
require 'header.php';

$email = $_SESSION['email'];
?>

<main id="main" class="main">

    <div class="pagetitle">
        
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Admin</li>
                <li class="breadcrumb-item active">Event Management</li>
                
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
                                    Active Events
                                </h5>



                                <!-- Table with stripped rows -->
                                <table class="table datatable">
                                    <thead>
                                        <tr>
                                            <th  style="color:green"; scope="col">Sl no</th>
                                            <th   style="color:green";scope="col">Event id</th>
                                            <th  style="color:green";scope="col">Event Name</th>
                                            <th  style="color:green";scope="col">Venue</th>
                                            <th  style="color:green";scope="col">Date</th>
                                            <th  style="color:green";scope="col">Starting Time</th>
                                            <th  style="color:green";scope="col">Ending Time</th>
                                            <th  style="color:green";scope="col">Instructions</th>
                                            <th  style="color:green";scope="col">Coordinator</th>

                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php
                                        
                                        date_default_timezone_set('Asia/Kolkata'); // Set your desired timezone here
                                        $time = date("H"); 


                                        date_default_timezone_set('Asia/Kolkata');
                                        $date = date("Y-m-d");
                                        $sql = "SELECT * FROM `event` WHERE date ='$date' and $time BETWEEN stime AND etime-1";
                                        //echo $sql;


                                        $data = select_data($sql);

                                        $n = 1;

                                        while ($row = mysqli_fetch_assoc($data)) {

                                            $stime=$row['stime'] . ":00";
                                            $etime=$row['etime'] . ":00";


                                            ?>
                                            <tr>
                                                <th scope='row'>
                                                    <?php echo $n++; ?>
                                                </th>
                                                <td>
                                                    <?php echo $row['eventid'] ?>
                                                </td>
                                             
                                                <td>
                                                    <?php echo $row['title'] ?>
                                                </td>
                                                <td>
                                                    <?php echo $row['venue'] ?>
                                                </td>
                                                <td>
                                                    <?php echo $row['date'] ?>
                                                </td>
                                                <td>
                                                    <?php echo convertTime($stime); ?>
                                                </td>
                                                <td>
                                                    <?php echo convertTime($etime);?>
                                                </td>
                                                
                                                <td>
                 <div class="btn-group">
                            <a class="btn btn-success" data-bs-toggle="modal" data-bs-target="#verticalycentered2"
                              onclick="passdes('<?php echo $row['instructions'] ?>')">View instructions</a>

                          </div>
                </td>
                                                <td>
                                                    <?php echo $row['coordinator'] ?>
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

            <div class="modal fade" id="verticalycentered2" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title"><b>Event Instructions</b></h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-body">
             
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div><!-- End Vertically centered Modal-->


</main><!-- End #main -->

<script>
  

  function passdes(valuee) {
    // alert(valuee)
    document.getElementById("modal-body").innerHTML = valuee;
  }
</script>


<?php

echo "admin :";
echo $email;

?>




</div>
</section>

</main><!-- End #main -->

<?php


require 'footer.html';

?>
