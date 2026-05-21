<?php
require 'header.php';

$email=$_SESSION['email'];
?>

  <main id="main" class="main">

    <div class="pagetitle">
      
      <nav>
        <ol class="breadcrumb">
        <li class="breadcrumb-item active">Teacher</li>
          
          <li class="breadcrumb-item active">My classroom</li>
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
    My Class Rooms
            </h5>


         
              <!-- Table with stripped rows -->
              <table class="table datatable">
                <thead>
                  <tr>
                   <th style="color:green" scope="col">Sl no</th>
                    <th style="color:green"scope="col">Course</th>
                    <th style="color:green"scope="col">Semester</th>
                    <th style="color:green"scope="col">Subject</th>
                    <th style="color:green"scope="col">View Class</th>
                   
                  
                  </tr>
                </thead>
                <tbody>
 
                <?php 

           
             
               $sql = "SELECT * FROM classroom cr,academic a,course c WHERE cr.th_email= '$email' and cr.course=a.id and a.course=c.course_id ";
              // echo $sql;


                $data=select_data($sql);

                $n=1;

                while ($row = mysqli_fetch_assoc($data)) {
                  
                  ?>
                  <tr>
                 <th scope='row'><?php echo $n++; ?></th>
                
                 <td> <?php echo $row['course'] ?></td>
                 <td> <?php echo $row['semester'] ?></td>
                 <td><b><?php echo $row['subject'] ?></b></td>
                 <td>
  <a href="viewclassroom.php?cid=<?php echo $row['cid'];?>">
    <button type="button" class="btn btn-outline-success">View </button>
  </a>
</td>

                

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
