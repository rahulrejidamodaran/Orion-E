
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
$description=$_POST['des'];
$cid=$_POST['cid'];


//setting target
$target_dir = "../../uploads/class/"; 

$sql="INSERT INTO announcement( title,des,th_email,csid)
 VALUES ('$title','$description','$email','$cid')";

insert_data($sql);


//fetching announcement id to upload the picture
$dd=select_data("select max(id) as id from announcement");
$row=mysqli_fetch_assoc($dd);


//storing the fetched  id to a varible
$id=$row['id'];


//putting the image name to the targetd directory
$imageFileType= strtolower(pathinfo(basename($_FILES["fileToUpload"]["name"]),PATHINFO_EXTENSION));
$target_file = $target_dir ."class_".$id.".".$imageFileType;

//for image path section
$target_dirimg = "../uploads/class/";
$target_fileimg = $target_dirimg ."class_".$id.".".$imageFileType;



$sql1="UPDATE announcement SET img='$target_fileimg' WHERE id='$id'";
 
update_data($sql1);

if(move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file))
{
?>
<script>
 
 let timerInterval
Swal.fire({
  icon:'success',
  title: 'Announcement',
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
    window.location.replace('../viewclassroom.php?cid=<?php echo $cid;?>');

  }
});
</script>
<?php
}
?>
    </body>
</html>
