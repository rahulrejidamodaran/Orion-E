<?php
require 'header.php';

$email = $_SESSION['email'];

?>

<main id="main" class="main">
    <div class="pagetitle">
       
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item active">Student</li>
                <li class="breadcrumb-item active">Teacher Appraisal</li>
                <li class="breadcrumb-item active">View my Rating</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->


    <div class="card">

                 <div class="card-body">
                <h5 class="card-title">Detailed Result List</h5>



                <!-- Table with stripped rows -->
                <table class="table datatable">
                  <thead>
                    <tr>
                      <th style="color:green"; scope="col">Slno.</th>
                      <th style="color:green"; scope="col">Teacher</th>
                      <th style="color:green"; scope="col">Ending date</th>
                      <th style="color:green"; scope="col">View</th>
                     

                    

                    </tr>
                  </thead>
                  <tbody>

                    <?php
                   // $sql ="SELECT * FROM student s, question q ,course c WHERE q.s_email='$email' and s.email='$email'";
                   $sql="SELECT * FROM question q,appraiser app, academic a,teacher t where q.s_email='$email' and q.acid=a.id and a.th_email=t.email and q.appid=app.id";
                    //echo $sql;


                    $data = select_data($sql);

                    $n = 1;

                    while ($row = mysqli_fetch_assoc($data)) {

                      ?>
                      <tr>
                        <th scope='row'>
                          <?php echo $n++; ?>
                        </th>
                      
                       
                       
                        <td><b>
                          <?php echo $row['full_name'] ?></b>
                        </td>

                        
                        <td>
                          <?php echo $row['edate'] ?>
                        </td>

                        <td>
    <div class="btn-group">
        <a  style="color:white"; class="btn btn-success view-response" data-bs-toggle="modal" data-bs-target="#responseModal" onclick="passvalue('<?php echo $row['q1'];?>','<?php echo $row['q2'];?>'
        ,'<?php echo $row['q3'];?>','<?php echo $row['q4'];?>','<?php echo $row['q5'];?>','<?php echo $row['comm'];?>')">My Response</a>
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
                <h5 class="modal-title">My Rating</h5>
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
function passvalue(q1,q2,q3,q4,q5,comm)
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

    document.getElementById("comm").innerHTML =comm;

}
</script>



                    </div></div>




                                <?php


                                require 'footer.html';

                                ?>