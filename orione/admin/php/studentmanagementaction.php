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
$upgrade=$_POST['upgrade'];
//echo $upgrade;
$Alumni="*Alumni";
//echo $Alumni;

if($upgrade!=$Alumni)
{

$sql="UPDATE student SET semester='$upgrade'  where course='$course' and semester='$sem'";
//echo $sql;
$result=update_data($sql);

if(($result==TRUE))
{
?>
<script>
 
 let timerInterval
Swal.fire({
  icon:'success',
  title: 'Students Updated',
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
    window.location.replace('../studentmanagement.php');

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
  title: 'Failed student updation ',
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

}
else
{
  $sql1="SELECT * FROM student where course='$course' and semester='$sem'";
 // echo $sql1;
  $data = select_data($sql1);

  while ($row = mysqli_fetch_assoc($data)) {
    $name=$row['full_name'];
   // echo"<br> name =$name";
    $dateofbirth = $row['dob'];
  
  // echo "<br> THe dob is $dateofbirth<br>";

   //for age
   date_default_timezone_set('Asia/Kolkata');
   $currentDate = date("Y-m-d");
  // echo "current date $currentDate";

   //for year
   date_default_timezone_set('Asia/Kolkata');
   $year = date("Y");
  // echo "<br>The year is $year<br>";

   
// Convert the date strings to DateTime objects
$dob = new DateTime($dateofbirth);
$current = new DateTime($currentDate);


   
// Calculate the difference in years
$age = $current->diff($dob)->y;

   //echo "The age of $name is  $age<br> ";


   $full_name=$row['full_name'];
   $address=$row['address'];
   $gender=$row['gender'];
   $dob=$row['dob'];
   $blood=$row['blood'];
   $email=$row['email'];
   $phone=$row['phone'];
   $password=$row['password'];
   $confirm=$row['confirm'];
   $course=$row['course'];
   $img=$row['img'];
   

   $sql2="INSERT INTO alumni(full_name,address,gender,dob,blood,email,ph,password,confirm,course,img,age,year)
    values ('$full_name','$address','$gender','$dob','$blood','$email','$phone','$password','$confirm','$course','$img','$age','$year')";
   $data1=insert_data($sql2);

   $sql3="UPDATE login SET usertype=3, status=1 where email='$email'";
   $data4=update_data($sql3);

   $sql4="DELETE FROM student where  course='$course' and semester='$sem'";
   $data2=update_data($sql4);
   
?>
<?php
  }


 

?>
<?php



if ($data2 && ($data4 == TRUE))

{
?>
<script>
 
 let timerInterval
Swal.fire({
  icon:'success',
  title: 'Alumni Updated',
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
    window.location.replace('../studentmanagement.php');

  }
});s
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
  title: 'Failed,',
  html: 'Wrong course or semester ',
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
} }
?>




    </body>
</html