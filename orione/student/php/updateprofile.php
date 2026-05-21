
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

$full_name= $_POST['full_name'];

$address= $_POST['address'];

$gender= $_POST['gender'];

$dob= $_POST['dob'];

$blood= $_POST['blood'];

$email= $_SESSION['email'];

$course= $_POST['course'];

$semester= $_POST['semester'];

$phone= $_POST['phone'];

$sql="UPDATE student SET full_name = '$full_name' , address = '$address', gender = '$gender', dob ='$dob', course = '$course', semester ='$semester',
phone = '$phone', blood='$blood' WHERE email ='$email'";
//echo $sql;

if(update_data($sql))
{
?>
<script>
 
 let timerInterval
Swal.fire({
  icon:'success',
  title: 'Updating!',
  html: 'updating  profile',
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
    window.location.replace('../profile.php');

  }
});
</script>
<?php

}

?>
    </body>
</html