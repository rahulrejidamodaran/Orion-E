<?php
require 'header.php';

$email = $_SESSION['email'];
$cid = $_GET['cid'];
echo $cid;

?>
<main id="main" class="main">

  <div class="pagetitle">
   
    <nav>
      <ol class="breadcrumb">
        
        <li class="breadcrumb-item active">Student</li>
        <li class="breadcrumb-item active">Classroom</li>
      </ol>
    </nav>
    
  </div><!-- End Page Title -->




  <div class="col-md-8">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Announcements</h5>
        <?php
        $sql = "SELECT * FROM announcement where csid='$cid'";
        // echo $sql;
        $data = select_data($sql);
        $n = 1;
        while ($row = mysqli_fetch_array($data)) {

          ?>


          <div class="accordion-item">
            <h2 class="accordion-header" id="flush-headingThree">
              <button class="accordion-button collapsed" style="text-transform:capitalize;" type="button"
                data-bs-toggle="collapse" data-bs-target="#flush-collapse<?php echo $row['id']; ?>" aria-expanded="false"
                aria-controls="flush-collapseThree">
                <?php echo $row['title']; ?>
              </button>
            </h2>
            <div id="flush-collapse<?php echo $row['id']; ?>" class="accordion-collapse collapse"
              aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
              <div class="accordion-body row">
                <div class="col-md-8">
                  <p>
                    <?php echo $row['des']; ?>
                  </p>
                </div>
                <div class="col-md-4"><a href="<?php echo $row['img']; ?>" class="btn btn-danger">Download</a></div>
                <div class="col-md-12">
                  <?php echo $row['time']; ?>
                </div>


              </div>
            </div>
          </div>



          <?php
        }
        ?>
      </div>
    </div>
  </div>
  </div>

</main>











</main><!-- End #main -->


<?php

echo "Sudent :";
echo $email;

?>




</div>
</section>

</main><!-- End #main -->

<?php


require 'footer.html';

?>