<?php
require 'header.php';

$email = $_SESSION['email'];
?>

<main id="main" class="main">

  <div class="pagetitle">
    
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#">Admin</a></li>
        <li class="breadcrumb-item active">Complaint Management</li>
        <li class="breadcrumb-item active"> NEw Complaint</li>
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
                  Complaints
                </h5>



                <!-- Table with stripped rows -->
                <table class="table datatable">
                  <thead>
                    <tr>
                      <th  style="color:green";scope="col">Sl-no</th>
                      <th  style="color:green";scope="col">Name</th>
                      <th  style="color:green";scope="col">Tiltle</th>
                      <th  style="color:green";scope="col">Priority</th>

                      <th  style="color:green";scope="col">Email</th>
                      <th  style="color:green";scope="col">Date of submition</th>
                      <th  style="color:green";scope="col">Description</th>
                      <th  style="color:green";scope="col">Action</th>

                    </tr>
                  </thead>
                  <tbody>

                    <?php

                /*  $sql = " SELECT a.full_name,l.usertype,c.* FROM alumni a, login l,complaint c where a.email=l.email and c.email=a.email and c.status='0' UNION ALL
                SELECT  a.full_name,l.usertype,c.* FROM student a, login l,complaint c where a.email=l.email and c.email=a.email
                UNION ALL
                SELECT a.full_name,l.usertype,c.* FROM teacher a, login l,complaint c where a.email=l.email and c.email=a.email ";*/

             $sql="  SELECT a.full_name,l.usertype,c.*
FROM alumni a, login l,complaint c
WHERE a.email=l.email AND c.email=a.email
AND c.status='0'
UNION ALL
SELECT a.full_name,l.usertype,c.*
FROM student a, login l,complaint c
WHERE a.email=l.email AND c.email=a.email
AND c.status='0'
UNION ALL
SELECT a.full_name,l.usertype,c.*
FROM teacher a, login l,complaint c
WHERE a.email=l.email AND c.email=a.email
AND c.status='0'";

               // echo $sql;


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
                          <?php echo $row['title'] ?>
                        </td>

                        <td><b>
                          <?php echo $row['priority'] ?>
                        </td>
                        <td>
                          <?php echo $row['email'] ?>
                        </td>
                        <td>
                          <?php echo $row['date'] ?>
                        </td>

                        <td>
                          <div class="btn-group">
                            <a class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#verticalycentered2"
                              onclick="passdes('<?php echo $row['discription'] ?>')">View</a>

                          </div>
                        </td>

                        <td>
                          <div class="btn-group">
                            <a class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#verticalycentered"
                              onclick="passid(<?php echo $row['id'] ?>)">reply</a>

                          </div>
                        </td>
                      </tr>


                      <?php $id = $row['id'] ?>

                      <?php
                    }
                    ?>

                  </tbody>
                </table>
               

              </div>
            </div>

          </div>
        </div>
      </section>

      <div class="modal fade" id="verticalycentered" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <div class="card">
                <div class="card-body">
                  <h5 class="card-title">Reply</h5>

                  

                  <!-- Reply section -->


                  <form class="row g-3" action="php/reply.php" method="POST">
                    <div class="col-md-12">
                      <div class="form-floating">
                        <input type="hidden" name="comid" class="form-control" id="complaintid" placeholder="Your Name">

                      </div>
                    </div>

                    <div class="col-12">
                      <div class="form-floating">
                        <textarea class="form-control" name="reply" id="reply" style=" height: 100px;"></textarea>
                        <label for="floatingTextarea">Reply</label>
                      </div>
                    </div>

                    <div class="text-center">
                      <button type="submit" class="btn btn-primary">Submit</button>
                      <button type="reset" class="btn btn-secondary">Reset</button>
                    </div>
                  </form><!-- End floating Labels Form -->
                </div>
              </div>
            </div><!-- End Vertically centered Modal-->
          </div>
        </div>
      </div>

      <div class="modal fade" id="verticalycentered2" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title"><b>Complaint Description</b></h5>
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
  function passid(valuee) {
    document.getElementById("complaintid").value = valuee;
  }


  function passdes(valuee) {
    
    document.getElementById("modal-body").innerHTML = valuee;
  }
</script>

<?php

echo "user :";
echo $email;

?>




</div>
</section>

</main><!-- End #main -->

<?php


require 'footer.html';

?>