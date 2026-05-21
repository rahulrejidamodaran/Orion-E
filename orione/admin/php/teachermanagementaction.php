<html>
    <head>
    <script type="text/javascript" src="swal/jquery.min.js"></script>
    <script type="text/javascript" src="swal/bootstrap.min.js"></script>
    <script type="text/javascript" src="swal/sweetalert2@11.js"></script>
</head>
</body>

<?php
require '../../connect.php';

$course=$_POST['course'];
$sem=$_POST['sem'];
$teacher=$_POST['teacher'];


$sql="INSERT INTO `academic`( `course`, `semester`,`th_email` )VALUES('$course','$sem','$teacher')";
//echo $sql;
$result=insert_data($sql);

if(($result==TRUE))
{
?>
<script>
 
 let timerInterval
Swal.fire({
  icon:'success',
  title: 'Teacher Assigned',
  html: 'updating ',
  timer: 1300,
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
    window.location.replace('../teacheracademic.php');

  }
});
</script>
<?php

}

else
{

?>

<script>
 
 let timerInterval
Swal.fire({
  icon:'info',
  title: 'Failed',
  html: 'updating ',
  timer: 1300,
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
    window.location.replace('../../error404.html');

  }
});
</script>
<?php
}
?>
    </body>
</html