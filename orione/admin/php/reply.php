<html>
    <head>
    <script type="text/javascript" src="swal/jquery.min.js"></script>
    <script type="text/javascript" src="swal/bootstrap.min.js"></script>
    <script type="text/javascript" src="swal/sweetalert2@11.js"></script>
    </head>
   
    <body>

<?php

require '../../connect.php';

$id=$_POST['comid'];
$reply=$_POST['reply'];


$sql="UPDATE complaint SET reply='$reply',status='1' WHERE id='$id'";
//echo $sql;
update_data($sql);


?>
<script>
 
 let timerInterval
Swal.fire({
  icon:'success',
  title: 'processing!',
  html: 'Setting reply',
  timer: 1800,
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
    window.location.replace('../newcomplaints.php');

  }
});
</script>
    </body>
</html>
