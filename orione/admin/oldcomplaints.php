<?php
require 'header.php';

$email=$_SESSION['email'];
?>

  <main id="main" class="main">

    <div class="pagetitle">
     
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Admin</a></li>
          <li class="breadcrumb-item active">Complaint Management</li>
          <li class="breadcrumb-item active">Old Complaints</li>
        </ol>
      </nav>
    </div>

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

              <table class="table datatable">
                <thead>
                  <tr>
                   <th  style="color:green";scope="col">Sl-no</th>
                    <th  style="color:green";scope="col">Tiltle</th>
                    <th  style="color:green";scope="col">Priority</th>
                    <th  style="color:green";scope="col">Email</th>
                    <th  style="color:green";scope="col">Date of submition</th>
                    <th  style="color:green";scope="col">Reply</th>                  
                  </tr>
                </thead>
                <tbody>
 
                <?php 

           
             
               $sql = "SELECT * FROM `complaint` WHERE status='1'";

                $data=select_data($sql);

                $n=1;

                while ($row = mysqli_fetch_assoc($data)) {
                  
                  ?>
                  <tr>
                 <th scope='row'><?php echo $n++; ?></th>
                
                 <td> <?php echo $row['title'] ?></td>
                 <td><?php echo $row['priority'] ?></td>
                 <td><?php echo $row['email'] ?></td>
                 <td><?php echo $row['date'] ?></td>
                 <td>
                          <div class="btn-group">
                            <a class="btn btn-success" data-bs-toggle="modal" data-bs-target="#verticalycentered2"
                              onclick="passdes('<?php echo $row['reply'] ?>')">View Reply</a>

                          </div>
                        </td>
              
                 </tr>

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

<!--Modal-->
              
      <div class="modal fade" id="verticalycentered2" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title"><b>Reply</b></h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-body">
             
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>

<!-- End Modal-->
                
  </main>

<script>
 
 // function to pass the values for modal

  function passdes(valuee) {
    
    document.getElementById("modal-body").innerHTML = valuee;
  }
  </script>


      </div>
    </section>

  </main>

<?php 


require 'footer.html';

?>
