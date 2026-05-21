<?php
include 'header.php';

$email = $_SESSION['email'];
?>

<main id="main" class="main">

  <div class="pagetitle">
  
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Admin</a></li>
        <li class="breadcrumb-item active"> Rejected Teacher List</li>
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
                <h5 class="card-title">RejectedList</h5>



                <!-- Table with stripped rows -->
                <table class="table datatable">
                  <thead>
                    <tr>
                      <th  style="color:green"; scope="col">Slno.</th>
                      <th   style="color:green";scope="col">Full Name</th>
                      <th   style="color:green";scope="col">Address</th>
                      <th   style="color:green";scope="col">Gender</th>
                     
                      <th   style="color:green";scope="col">Email</th>
                      <th   style="color:green";scope="col">phone</th>
                      <th   style="color:green";scope="col">Qualification</th>
                      <th   style="color:green";scope="col">Experience</th>
                      <th   style="color:green";scope="col">Institution</th>
                      <th   style="color:green";scope="col">Department</th>

                    </tr>
                  </thead>
                  <tbody>

                    <?php
                    $sql = "SELECT * FROM teacher WHERE email IN (SELECT email FROM `login` WHERE status = -1)";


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
                          <?php echo $row['address'] ?>
                        </td>
                        <td>
                          <?php echo $row['gender'] ?>
                        </td>
                       
                        <td>
                          <?php echo $row['email'] ?>
                        </td>
                        <td>
                          <?php echo $row['phone'] ?>
                        </td>
                        <td>
                          <?php echo $row['qualification'] ?>
                        </td>
                        <td>
                          <?php echo $row['exp'] ?>
                        </td>
                        <td>
                          <?php echo $row['ins'] ?>
                        </td>
                        <td>
                          <?php echo $row['department'] ?>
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