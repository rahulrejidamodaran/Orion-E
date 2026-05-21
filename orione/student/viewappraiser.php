<?php
include 'header.php';


?>

  <main id="main" class="main">

    <div class="pagetitle">
      
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Student</a></li>
          <li class="breadcrumb-item active">Teacher Appraisal </li>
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
                <h5 class="card-title">Teacher Appraisal List</h5>


         
              <!-- Table with stripped rows -->
              <table class="table datatable">
                <thead>
                  <tr>
                    <th style="color:green";scope="col">Slno.</th>
                    
                    
                    <th style="color:green";scope="col">Name</th>

                    <th style="color:green";scope="col">End-Date</th>
                    
                    <th style="color:green";scope="col">Appraisal</th>
                    
                  </tr>
                </thead>
                <tbody>
 
                <?php 


              date_default_timezone_set('Asia/Kolkata');
              $date = date("Y-m-d"); 
              $sql = "SELECT DISTINCT t.full_name, t.department, app.id AS appraiser_id, app.edate AS edate, a.id AS acid
              FROM teacher t
              JOIN academic a ON t.email = a.th_email
              JOIN student s ON a.course = s.course AND a.semester = s.semester
              LEFT JOIN appraiser app ON t.email = app.th_email
              WHERE app.status = 1
              AND app.edate > '$date'
              AND app.id NOT IN (SELECT DISTINCT appid FROM question where s_email='$email')";
             //echo $sql;

             
             
              


              //$sql = "SELECT * FROM appraiser a, teacher t WHERE t.email=a.th_email and status='1' and edate>$date";
              

                $data=select_data($sql);

                $n=1;

                while ($row = mysqli_fetch_assoc($data)) {
                  
                  ?>
                  <tr>
                 <th scope='row'><?php echo $n++; ?></th>

               
                 
                 <td><?php echo $row['full_name'] ?>  (
                     <?php echo $row['department'] ?> )</td>

                     <td>
                          <?php echo $row['edate'] ?>
                        </td>
                     

                 
                 
                        
                
                 
                 
                

                        <td>
                          <div class="btn-group">
                            <a href="teacherrating(2).php?id=<?php echo $row['appraiser_id']; ?>&acid=<?php echo $row['acid']; ?>" class="btn btn-info btn-sm">Complete Appraisal</a>
 
                             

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

  </main><!-- End #main -->


      <?php 

    
      ?>




      </div>
    </section>

  </main><!-- End #main -->

  <?php 

include 'footer.html';

?>
