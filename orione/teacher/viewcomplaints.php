<?php
require 'header.php';

$email=$_SESSION['email'];
?>

  <main id="main" class="main">

    <div class="pagetitle">
      
      <nav>
        <ol class="breadcrumb">
         
        <li class="breadcrumb-item">Teacher Complaints</li>
        <li class="breadcrumb-item active">View complaint</li>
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
                   <th style="color:green"scope="col">Sl no</th>
                    <th style="color:green"scope="col">Tiltle</th>
                    <th style="color:green"scope="col">Priority</th>
                    <th style="color:green"scope="col">Date of submition</th>
                    <th style="color:green"scope="col">Discription</th>
                  
                  </tr>
                </thead>
                <tbody>
 
                <?php 

           
             
               $sql = "SELECT * FROM `complaint` WHERE email= '$email' and reply='0'";


                $data=select_data($sql);

                $n=1;

                while ($row = mysqli_fetch_assoc($data)) {
                  
                  ?>
                  <tr>
                 <th scope='row'><?php echo $n++; ?></th>
                
                 <td><b> <?php echo $row['title'] ?></td></b>
                 <td><?php echo $row['priority'] ?></td>
                 <td><?php echo $row['date'] ?></td>
                <!-- <td> <button type="button" class="btn btn-primary btn-sm"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        title="<?php //echo $row['discription'] ?>">
                                                        View Instructions
                                                    </button> </td>-->
                 
                 <td>
                          <div class="btn-group">
                            <a class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#verticalycentered2"
                              onclick="passdes('<?php echo $row['discription'] ?>')">View</a>

                          </div>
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


      <?php 

      echo "user :";
      echo $email;

      ?>




      </div>
    </section>

  </main><!-- End #main -->

  <script>
 


  function passdes(valuee) {
    // alert(valuee)
    document.getElementById("modal-body").innerHTML = valuee;
  }
</script>

<?php 


require 'footer.html';

?>
