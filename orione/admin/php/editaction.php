
<html>
    <head>
    <script type="text/javascript" src="swal/jquery.min.js"></script>
    <script type="text/javascript" src="swal/bootstrap.min.js"></script>
    <script type="text/javascript" src="swal/sweetalert2@11.js"></script>
</head>
</body>

<?php
session_start();

require '../../connect.php';

$tid=$_SESSION['id'];

$course=$_POST['course'];
$sem=$_POST['sem'];
$teacher=$_POST['teacher'];

//echo $tid;
//echo $course;
//echo $sem;
//echo $teacher;


$sql="UPDATE academic SET course = '$course' , semester = '$sem', th_email = '$teacher' where id='$tid'";
//echo $sql;

if(update_data($sql))
{
?>
<script>
 
 let timerInterval
Swal.fire({
  icon:'success',
  title: 'Updating!',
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
    window.location.replace('../teachermanagement.php');

  }
});
</script>
<?php

}
else

{
  echo "failed";
}

?>
    </body>
</html