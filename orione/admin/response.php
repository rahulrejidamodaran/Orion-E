<?php
require 'header.php';

$email = $_SESSION['email'];
$id = $_GET['id'];
// $academic_id = $_GET['acid'];

// echo " hai it is $academic_id";


?>



<main id="main" class="main">



    <div class="pagetitle">
        
        <nav>
            <ol class="breadcrumb">
                
                <li class="breadcrumb-item active">Admin</li>
                <li class="breadcrumb-item active">Teacher Appraisal</li>


            </ol>
        </nav>
    </div><!-- End Page Title -->




    <?php
    $sql = "SELECT * FROM appraiser a, teacher t WHERE t.email=a.th_email and a.id='$id' ";



    $data = select_data($sql);
    $row = mysqli_fetch_assoc($data);
    $n = 1;


    $t_email = $row["email"];
    // echo $t_email;
    
    $t_sql = "select * from teacher where email='$t_email';";
    $tdata = select_data($t_sql);
    // echo $t_sql;
    $trow = mysqli_fetch_assoc($tdata);


    ?>




    <section class="section dashboard">
        <div class="row">

            <section class="section">
                <div class="row">




                    <div class="col-lg-12">

                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title text-center">Teacher Details</h5>


                                <div class="row g-0 pb-4">
                                    <div class="col-md-4">
                                        <img src="../uploads/profile/<?php echo $trow['img']; ?>" class="img-fluid rounded-start" alt="...">
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title">
                                                <?php echo $trow['full_name']; ?>
                                            </h5>
                                            <p class="card-text"><b style="color:#012970;" ;> Department : </b><B style="color:green;">
                                                    <?php echo $trow['department']; ?>
                                                </B>
                                            </p>
                                            <p class="card-text"><b style="color:#012970;" ;> Gender : </b><B style="color:green;">
                                                    <?php echo $trow['gender']; ?>
                                                </b><br></p>



                                            <p class="card-text"><b style="color:#012970;" ;> Email : </b><B style="color:green;">
                                                                           <?php echo $trow['email']; ?>
                                                </b>
                                            </p>
                                            <p class="card-text"><b style="color:#012970;" ;> Phone No. : </b><B style="color:green;">
                                                    <?php echo $trow['phone']; ?>
                                                </b><br></p>



                                        </div>
                                    </div>
                               
                              
                                <h5 class="card-title text-center">Response Overview</h5>

                                <!-- Default Card -->
                                
                                    <?php
                                    $sql = "SELECT AVG(q1) ,AVG(q2),AVG(q3),AVG(q4),AVG(q5) FROM question WHERE appid='$id'";

                                    $data = select_data($sql);
                                    $row = mysqli_fetch_assoc($data);
                                    // echo $sql;

                                    ?>
                                    <div class="card-body">


                                        <div class="row text-center">
                                            <div class="col-md-4">
                                                <h5 class="card-title  pb-1">Teaching Style</h5>
                                                <div class="progress" style="height:35px;">
                                                    <div class="progress-bar progress-bar-striped bg-success progress-bar-animated" role="progressbar" style="width:<?php echo $row["AVG(q1)"]*20; ?>%;height:35px;"
                                                        aria-valuenow="<?php echo $row["AVG(q1)"]*20; ?>" aria-valuemin="0" aria-valuemax="<?php echo $row["AVG(q1)"]*20; ?>"><?php echo $row["AVG(q1)"]*20; ?>%
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <h5 class="card-title  pb-1">Clarity</h5>
                                                <div class="progress" style="height:35px;">
                                                    <div class="progress-bar progress-bar-striped bg-warning progress-bar-animated" role="progressbar" style="width:<?php echo $row["AVG(q2)"]*20; ?>%;height:35px;"
                                                        aria-valuenow="<?php echo $row["AVG(q2)"]*20; ?>" aria-valuemin="0" aria-valuemax="<?php echo $row["AVG(q2)"]*20; ?>"><?php echo $row["AVG(q2)"]*20; ?>%
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <h5 class="card-title  pb-1">Communication</h5>
                                                <div class="progress" style="height:35px;">
                                                    <div class="progress-bar progress-bar-striped bg-info progress-bar-animated" role="progressbar" style="width:<?php echo $row["AVG(q3)"]*20; ?>%;height:35px;"
                                                        aria-valuenow="<?php echo $row["AVG(q3)"]*20; ?>" aria-valuemin="0" aria-valuemax="<?php echo $row["AVG(q3)"]*20; ?>"><?php echo $row["AVG(q3)"]*20; ?>%
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 offset-2">
                                                <h5 class="card-title  pb-1">Behaviour</h5>
                                                <div class="progress" style="height:35px;">
                                                    <div class="progress-bar progress-bar-striped bg-secondary progress-bar-animated" role="progressbar" style="width:<?php echo $row["AVG(q3)"]*20; ?>%;height:35px;"
                                                        aria-valuenow="<?php echo $row["AVG(q4)"]*20; ?>" aria-valuemin="0" aria-valuemax="<?php echo $row["AVG(q4)"]*20; ?>"><?php echo $row["AVG(q4)"]*20; ?>%
                                                    </div>
                                                </div>
                                               
                                            </div>
                                            <div class="col-md-4">
                                                <h5 class="card-title pb-1">Punctuality</h5>
                                                <div class="progress" style="height:35px;">
                                                    <div class="progress-bar progress-bar-striped bg-primary progress-bar-animated" role="progressbar" style="width:<?php echo $row["AVG(q5)"]*20; ?>%;height:35px;"
                                                        aria-valuenow="<?php echo $row["AVG(q5)"]*20; ?>" aria-valuemin="0" aria-valuemax="<?php echo $row["AVG(q5)"]*20; ?>"><?php echo $row["AVG(q5)"]*20; ?>%
                                                    </div>
                                                </div>
                                               
                                            </div>
                                        </div>






                                    </div>

                                    <div class="card-body">
                <h5 class="card-title">Detailed Result List</h5>



                <!-- Table with stripped rows -->
                <table class="table datatable">
                  <thead>
                    <tr>
                      <th  style="color:#012970;"scope="col">Slno.</th>
                      <th style="color:#012970;"scope="col">Full Name</th>
                      <th style="color:#012970;"scope="col">Gender</th>
                      <th style="color:#012970;"scope="col">Course</th>
                      <th style="color:#012970;"scope="col">Semester</th>
                      <th style="color:#012970;"scope="col">View</th>
                     

                    

                    </tr>
                  </thead>
                  <tbody>

                    <?php
                    $sql ="SELECT * FROM student s, question q ,course c WHERE s.email=q.s_email and q.appid='$id' and s.course=c.course_id";


                    $data = select_data($sql);

                    $n = 1;

                    while ($row = mysqli_fetch_assoc($data)) {

                      ?>
                      <tr>
                        <th scope='row'>
                          <?php echo $n++; ?>
                        </th>
                        <td><b style="color:#012970;">
                          <?php echo $row['full_name'] ?></B>
                        </td>
                       
                        <td>
                          <?php echo $row['gender'] ?>
                        </td>
                       
                        <td>
                          <?php echo $row['course'] ?>
                        </td>
                        <td>
                          <?php echo $row['semester'] ?>
                        </td>

                        <td>
    <div class="btn-group">
        <a class="btn btn-success view-response" data-bs-toggle="modal" data-bs-target="#responseModal" onclick="passvalue('<?php echo $row['full_name'] ?>','<?php echo $row['q1'];?>','<?php echo $row['q2'];?>'
        ,'<?php echo $row['q3'];?>','<?php echo $row['q4'];?>','<?php echo $row['q5'];?>','<?php echo $row['comm'];?>')">View Response</a>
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
                                </div><!-- End Default Card -->

                                </section>
    
<!-- Modal for displaying response overview -->
<div class="modal fade" id="responseModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Individual Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-body">
                <!-- Container for displaying the response overview -->
                <h5 class="card-title text-center p-1" id="stdname"></h5>
                <div class="row text-center">


                    <div class="col-md-12">
                        <h5 class="card-text p-2">Teaching Style</h5>
                        <div class="progress" style="height:35px;">
                        <div class="progress-bar progress-bar-striped bg-success progress-bar-animated" id="q1bar" role="progressbar" style="height:35px;width:60%;"
                            > <SPAN id="q1"></SPAN>  
                        </div>
                    </div>

                    <div class="col-md-12">
                        <h5 class="card-text p-1 mt-2">Clarity</h5>
                        <div class="progress" style="height:35px;">
                        <div class="progress-bar progress-bar-striped bg-warning progress-bar-animated" id="q2bar" role="progressbar" style="height:35px;width:60%;"
                            > <SPAN id="q2"></SPAN>  
                        </div>
                    </div>

                    <div class="col-md-12">
                        <h5 class="card-text p-1   mt-2">Communication</h5>
                        <div class="progress" style="height:35px;">
                        <div class="progress-bar progress-bar-striped bg-info progress-bar-animated" id="q3bar" role="progressbar" style="height:35px;width:60%;"
                            > <SPAN id="q3"></SPAN>  
                        </div>
                    </div>

                    <div class="col-md-12">
                        <h5 class="card-text p-1  mt-2">Behaviour</h5>
                        <div class="progress" style="height:35px;">
                        <div class="progress-bar progress-bar-striped bg-secondary progress-bar-animated" id="q4bar" role="progressbar" style="height:35px;width:60%;"
                            > <SPAN id="q4"></SPAN>  
                        </div>
                    </div>

                    <div class="col-md-12">
                        <h5 class="card-text p-1  mt-2">Punctuality</h5>
                        <div class="progress" style="height:35px;">
                        <div class="progress-bar progress-bar-striped bg-primary progress-bar-animated" id="q5bar" role="progressbar" style="height:35px;width:60%;"
                            > <SPAN id="q5"></SPAN>  
                        </div>
                    </div>

                    <div class="col-md-12">
                        <h5 class="card-text p-4  mt-3"><b>Comments</B></h5>
                       
                        <div class="" id="comm"
                            > <SPAN id="comm"></SPAN>  
                        </div>
                    </div>


                       
                    </div>
                    
                
           
        </div>
    </div>
</div>





<script>
function passvalue(name,q1,q2,q3,q4,q5,comm)
 {
    document.getElementById("stdname").innerHTML = name;

    document.getElementById("q1").innerHTML = q1*20+"%";
    var q1bar = document.getElementById('q1bar');
    q1bar.style.width = q1*20+"%";

    document.getElementById("q2").innerHTML = q2*20+"%";
    var q2bar = document.getElementById('q2bar');
    q2bar.style.width = q2*20+"%";

    
    document.getElementById("q3").innerHTML = q3*20+"%";
    var q3bar = document.getElementById('q3bar');
    q3bar.style.width = q3*20+"%";

    
    document.getElementById("q4").innerHTML = q4*20+"%";
    var q4bar = document.getElementById('q4bar');
    q4bar.style.width = q4*20+"%";

    
    document.getElementById("q5").innerHTML = q5*20+"%";
    var q5bar = document.getElementById('q5bar');
    q5bar.style.width = q5*20+"%";

    document.getElementById("comm").innerHTML = comm;

}
</script>








                                <?php


                                require 'footer.html';

                                ?>