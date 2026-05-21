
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

$title=$_POST['title'];
$priority=$_POST['priority'];
$dis=$_POST['dis'];

date_default_timezone_set('Asia/Kolkata');
$date = date("Y-m-d"); 

//echo "$title";

$reply=0;

$sql="INSERT INTO complaint( `title`,`priority` , `discription`, `reply`, `date`,`email`)
 VALUES ('$title','$priority','$dis','$reply','$date','$email')";

$result=insert_data($sql);

if($result==true)
{
?>

<script>
 
 let timerInterval
Swal.fire({
  icon:'success',
  title: 'processing!',
  html: 'complaint registered',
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
    window.location.replace('../viewcomplaints.php');

  }
});
</script>
<?php
}
else {
echo "failed";
}
?>

    </body>
</html>
