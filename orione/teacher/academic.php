<?php
require 'header.php';

$email=$_SESSION['email'];
?>

  <main id="main" class="main">

    <div class="pagetitle">
     
      <nav>
        <ol class="breadcrumb">
        <li class="breadcrumb-item active">Teacher</li>
          
          <li class="breadcrumb-item active">My academic list</li>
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
   Academic List
            </h5>

     

         
              <!-- Table with stripped rows -->
              <table class="table datatable">
                <thead>
                  <tr>
                   <th style="color:green" scope="col">Sl no</th>
                    <th style="color:green" scope="col">Course</th>
                    <th style="color:green" scope="col">Semester</th>
                   
                  </tr>
                </thead>
                <tbody>
 
                <?php 

           
             
               $sql = "SELECT * FROM academic a, course c WHERE a.th_email ='$email' and a.course=c.course_id";


                $data=select_data($sql);

                $n=1;

                while ($row = mysqli_fetch_assoc($data)) {
                  
                  ?>
                  <tr>
                 <th scope='row'><?php echo $n++; ?></th>
                
                 <td> <b style="color:#012970"><?php echo $row['course'] ?></b></td>
                 <td><b style="color:#012970"><?php echo $row['semester'] ?></b></td>
               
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

      
     
   

    

  </main><!-- End #main -->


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
