<html>
    <head>
    <script type="text/javascript" src="swal/jquery.min.js"></script>
    <script type="text/javascript" src="swal/bootstrap.min.js"></script>
    <script type="text/javascript" src="swal/sweetalert2@11.js"></script>
</head>
</body>

<?php
require '../../connect.php';

$id=$_GET['id'];
$status=$_GET['status'];


$sql1="UPDATE book SET status='$status' WHERE id='$id'";
$sql2="UPDATE booking SET status='2' WHERE bookid='$id'";
//echo $sql2;
$result=update_data($sql1);
$result=update_data($sql2);


if(update_data($sql1)&&($status==2))
{
?>
<script>
 
 let timerInterval
Swal.fire({
  icon:'success',
  title: 'Booking Accepted',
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
    window.location.replace('../bookings.php');

  }
});
</script>
<?php

}

if(update_data($sql1)&&($status==0))
{

?>

<script>
 
 let timerInterval
Swal.fire({
  icon:'info',
  title: 'Booking Rejected',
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
    window.location.replace('../bookings.php');

  }
});
</script>
<?php
}
?>
    </body>
</html>