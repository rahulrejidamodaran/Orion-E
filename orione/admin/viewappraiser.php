<?php
include 'header.php';


?>

  <main id="main" class="main">

    <div class="pagetitle">
      
      <nav>
        <ol class="breadcrumb">
        
           <li class="breadcrumb-item ">Admin</li>
           <li class="breadcrumb-item active">Teacher Appraisal </li>
           <li class="breadcrumb-item active">View Appraisal </li>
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
                <h5 class="card-title">Active Appraisals</h5>


         
              <!-- Table with stripped rows -->
              <table class="table datatable">
                <thead>
                  <tr>
                    <th style="color:green";scope="col">Slno.</th>
                    
                    
                    <th  style="color:green";scope="col">Name</th>
                    <th style="color:green";scope="col">Response Count</th>
                    <th style="color:green";scope="col">Ending Date</th>
                   
                    
                    <th style="color:green";scope="col">Action</th>
                    
                  </tr>
                </thead>
                <tbody>
 
                <?php 


              date_default_timezone_set('Asia/Kolkata');
              $date = date("Y-m-d"); 

               $sql = "SELECT * FROM appraiser a, teacher t WHERE t.email=a.th_email and (status='1' and edate>='$date')";

                $data=select_data($sql);

                $n=1;

                while ($row = mysqli_fetch_assoc($data)) {

                  $appid=$row['id'];

                  $count=count_data("select * from question where appid='$appid';");
                  
                  ?>
                  <tr>
                 <th scope='row'><?php echo $n++; ?></th>

               
                 
                 <td> <b><?php echo $row['full_name'] ?></b> (<?php echo $row['department'] ?>)</td>
                 <td><?php echo $count; ?></td>

                 <td><?php echo $row['edate'] ?></td>
                 
                 
                
                 
                 
                 <td>
                          <div class="btn-group">
                            <a href="php/closeappraiseaction.php?id=<?php echo $row['id'];?>" class="btn btn-danger btn-sm" 
                             >Close Appraisal</a>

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


          <div class="card">
            <div class="card-body">
                <h5 class="card-title">Closed Appraisal</h5>


         
              <!-- Table with stripped rows -->
              <table class="table datatable">
                <thead>
                  <tr>
                    <th style="color:green";scope="col">Slno.</th>
                    
                    
                    <th style="color:green";scope="col">Name</th>
                    <th style="color:green";scope="col">Response Count</th>
                    <th style="color:green";scope="col">End Date</th>

                    <th style="color:green";scope="col">View</th>
                    
                   
                    
                  </tr>
                </thead>
                <tbody>
 
                <?php 


              date_default_timezone_set('Asia/Kolkata');
              $date = date("Y-m-d"); 

              $sql = "SELECT * FROM appraiser a, teacher t WHERE t.email=a.th_email  and (edate<=$date or status='0')";
              // echo $sql;
              

                $data=select_data($sql);

                $n=1;

                while ($row = mysqli_fetch_assoc($data)) {

                  $appid=$row['id'];

                  $count=count_data("select * from question where appid='$appid';");

                  
                  ?>
                  <tr>
                 <th scope='row'><?php echo $n++; ?></th>

               
                 
                 <td> <b><?php echo $row['full_name'] ?></b> (<?php echo $row['department'] ?>)</td>
                 <td><?php echo $count; ?></td>
                 <td><?php echo $row['edate'] ?></td>


                     <td>
                          <div class="btn-group">
                            <a  href="response.php?id=<?php echo $row['id'];?>" class="btn btn-info btn-sm" 
                              style="color:white";>View Responses</a>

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

      echo "admin :";
      echo $email;

      ?>




      </div>
    </section>

  </main><!-- End #main -->

  <?php 

include 'footer.html';

?>
