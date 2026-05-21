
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

$course=$_POST['course'];
$subject=$_POST['subname'];

$sql="INSERT INTO classroom( course,subject,th_email )
 VALUES ('$course','$subject','$email')";

insert_data($sql);


?>

<script>
 
 let timerInterval
Swal.fire({
  icon:'success',
  title: 'processing!',
  html: 'Class Room created',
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
    window.location.replace('../myclassroom.php');

  }
});
</script>
    </body>
</html>
