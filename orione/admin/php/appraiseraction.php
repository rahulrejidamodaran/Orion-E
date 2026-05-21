<html>
    <head>
    <script type="text/javascript" src="swal/jquery.min.js"></script>
    <script type="text/javascript" src="swal/bootstrap.min.js"></script>
    <script type="text/javascript" src="swal/sweetalert2@11.js"></script>
</head>
</body>

<?php
require '../../connect.php';


$date=$_POST['date'];

$teacher=$_POST['teacher'];
$status=1;


$sql="INSERT INTO `appraiser`( `th_email`, `edate`,`status` )VALUES('$teacher','$date','$status')";
//echo $sql;
$result=insert_data($sql);

if(($result==TRUE))
{
?>
<script>
 
 let timerInterval
Swal.fire({
  icon:'success',
  title: 'Appraisal Created',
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
    window.location.replace('../viewappraiser.php');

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