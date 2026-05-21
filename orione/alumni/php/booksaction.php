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
$sem=$_POST['sem'];
$sub=$_POST['sub'];
$book=$_POST['book'];
$name=$_POST['name'];
$address=$_POST['address'];
$bemail=$_POST['email'];
$phone=$_POST['ph'];

$status=0;

//$eid=$_POST['eid'];

//setting target
$target_dir = "../../uploads/books/"; 

$sql="INSERT INTO `book`( `course`, `semester`, `subject`, `bookname`, `name`, `address`, `bemail`,`bphone`,`email`,`status`) 
VALUES ('$course','$sem','$sub','$book','$name','$address','$bemail','$phone','$email','$status')";

insert_data($sql);

//fetching event id to upload the picture
$dd=select_data("select max(id) as id from book");
$row=mysqli_fetch_assoc($dd);


//storing the fetched event id to a varible
$id=$row['id'];


//putting the image name to the targetd directory
$imageFileType="jpg";
$target_file = $target_dir ."book_".$id.".".$imageFileType;




if(move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file))
{
?>
<script>
 
 let timerInterval
Swal.fire({
  icon:'success',
  title: '',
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
    window.location.replace('../mylibrary.php');

  }
});
</script>
<?php
}
?>

    </body>
</html>
