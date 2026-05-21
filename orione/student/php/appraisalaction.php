
<html>
    <head>
    <script type="text/javascript" src="swal/jquery.min.js"></script>
    <script type="text/javascript" src="swal/bootstrap.min.js"></script>
    <script type="text/javascript" src="swal/sweetalert2@11.js"></script>
    </head>
   
    <body>



<?php
session_start();

$email=$_SESSION['email'];



require '../../connect.php';

$q1=$_POST['rate_teaching'];

$q2=$_POST['rate_clarity'];

$q3=$_POST['rate_communication'];

$q4=$_POST['rate_behaviour'];

$q5=$_POST['rate_punctuality'];

$comm=$_POST['comm'];




$appid = $_POST['appraisal_id'];

$acid = $_POST['academic_id'];





$sql="INSERT INTO question ( appid, acid , q1, q2, q3, q4, q5, comm ,s_email)
 VALUES ('$appid','$acid ','$q1','$q2','$q3','$q4','$q5', '$comm','$email' )";

insert_data($sql);

//$sql="UPDATE appraiser SET status='0' where id=$appid";


?>

<script>
 
 let timerInterval
Swal.fire({
  icon:'success',
  title: 'processing!',
  html: 'Appraisal Completed',
  timer: 2000,
  timerProgressBar: true,
  didOpen: () => {
    Swal.showLoading()
    const b = Swal.getHtmlContainer().querySelector('b')
    timerInterval = setInterval(() => {
      b.textContent = Swal.getTimerLeft()
    }, 100)
  },
  willClose: () => {
    clearInterval(timerInterval)
  }
}).then((result) => {
  /* Read more about handling dismissals below */
  if (result.dismiss === Swal.DismissReason.timer) {
    window.location.replace('../viewappraiser.php');

  }
});
</script>
    </body>
</html>
