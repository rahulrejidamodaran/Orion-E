<?php



require 'header.php';

?>

<main id="main" class="main">

  <div class="pagetitle">
   
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Admin</a></li>
        <li class="breadcrumb-item">Event Management</li>
        <li class="breadcrumb-item active">Create Events</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Create Events</h5>

      <!-- Floating Labels Form -->
      <form class="row g-3" action="php/createeventaction.php" method="POST"  enctype="multipart/form-data">
        <div class="col-md-12">
          <div class="form-floating">
            <input type="text" class="form-control" id="floatingName" name="title" placeholder="Name of Event">
            <label for="floatingName">Name of Event</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-floating">
            <input type="text" class="form-control" id="floatingdesignation" name="venue" placeholder="Venue">
            <label for="floatingdesignation">Venue</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-floating">
            <input type="date" class="form-control" id="floatingDate" name="date" placeholder="Date">
            <label for="floatingDate">Date</label>
          </div>
        </div>

        <div class="col-md-6">
          <div class="col-md-12">
            <div class="form-floating mb-3">
              <select class="form-select" id="stime" name="stime" aria-label="State">
                <option selected disabled>Select Starting Time</option>

                <?php
                $sql = "SELECT * FROM `time`";


                $data = select_data($sql);

       

                while ($row = mysqli_fetch_assoc($data)) {

                  ?>
                  <option value="<?php echo $row['id']; ?>"><?php echo $row['time']; ?></option>

                  <?php
                }
                ?>




              </select>
              <label for="floatingstime">Starting Time</label>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="col-md-12">
            <div class="form-floating mb-3">
              <select class="form-select" id="etime" name="etime" aria-label="State">
                <option selected disabled>Select Ending Time</option>

                <?php
                $sql = "SELECT * FROM `time`";


                $data = select_data($sql);

                $n = 1;

                while ($row = mysqli_fetch_assoc($data)) {

                  ?>
                  <option value="<?php echo $row['id']; ?>"><?php echo $row['time']; ?></option>

                  <?php
                }
                ?>




              </select>
              <label for="floatingetime">Ending Time</label>
            </div>
          </div>
        </div>


       
        <!-- <div class="col-md-4"> 
      <div class="form-floating mb-3">
        <select class="form-select" id="floatingSelect" aria-label="State">
          <option selected>New York</option>
          <option value="1">Oregon</option>
          <option value="2">DC</option>
        </select>
        <label for="floatingSelect">State</label>
      </div>
    </div>
    <div class="col-md-2">
      <div class="form-floating">
        <input type="text" class="form-control" id="floatingZip" placeholder="Zip">
        <label for="floatingZip">Zip</label>
      </div>
    </div>-->
        <div class="col-12">
          <div class="form-floating">
            <textarea class="form-control" placeholder="Discription" name="ins" id="floatingTextarea"
              style="height: 100px;"></textarea>
            <label for="floatingTextarea">Instructions</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-floating">
            <input type="text" class="form-control" id="floatingdesignation" name="coor" placeholder="Coordinator">
            <label for="floatingdesignation">Coordinator</label>
          </div>
        </div>
        <div class="col-6">
                  <div class="form-floating mb-3">
           
                  <input type="file" class="form-control" id="image" placeholder="image" name="fileToUpload"
                   id="fileToUpload" accept="image/*" required>
                    <label for="floatingSelect">Add Image</label>
                  </div>
              </div>
       
        <div class="text-center">
          <button type="submit" class="btn btn-success" name="submit">Submit</button>
          <button type="reset" class="btn btn-secondary">Reset</button>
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
