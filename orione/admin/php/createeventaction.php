<html>
    <head>
    <script type="text/javascript" src="swal/jquery.min.js"></script>
    <script type="text/javascript" src="swal/bootstrap.min.js"></script>
    <script type="text/javascript" src="swal/sweetalert2@11.js"></script>
    </head>
   
    <body>

<?php

require '../../connect.php';

$title=$_POST['title'];
$venue=$_POST['venue'];
$date=$_POST['date'];
$stime=$_POST['stime'];
$etime=$_POST['etime'];
$ins=$_POST['ins'];
$coor=$_POST['coor'];

//$eid=$_POST['eid'];

//setting target
$target_dir = "../../uploads/events/"; 

$sql="INSERT INTO `event`( `title`, `venue`, `date`, `stime`, `etime`, `instructions`,`coordinator`) 
VALUES ('$title','$venue','$date','$stime','$etime','$ins','$coor')";

insert_data($sql);

//fetching event id to upload the picture
$dd=select_data("select max(eventid) as eventid from event");
$row=mysqli_fetch_assoc($dd);


//storing the fetched event id to a varible
$eventid=$row['eventid'];


//putting the image name to the targetd directory
$imageFileType="jpg";
$target_file = $target_dir ."event_".$eventid.".".$imageFileType;




if(move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file))
{
?>
<script>
 
 let timerInterval
Swal.fire({
  icon:'success',
  title: 'Creating Event',
  html: 'processing!',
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
    window.location.replace('../createevent.php');

  }
});
</script>
<?php
}
?>

    </body>
</html>
