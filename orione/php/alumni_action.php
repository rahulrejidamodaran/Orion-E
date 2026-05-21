<html>
    <head>
    <script type="text/javascript" src="swal/jquery.min.js"></script>
    <script type="text/javascript" src="swal/bootstrap.min.js"></script>
    <script type="text/javascript" src="swal/sweetalert2@11.js"></script>
</head>
</body>

<?php


require '../connect.php';

$name =$_POST['full_name'];
//echo "$A<br>";
$address=$_POST['address'];
//echo "$B<br>";
$gender= $_POST['gender'];
//echo "$C<br>";
$dob =$_POST['dob'];
//echo "$D<br>";
$age =$_POST['age'];

$blood =$_POST['blood'];
//echo "$E<br>";
$email=$_POST['email'];

$ph=$_POST['phone'];

$password = $_POST['password'];

$confirm= $_POST['confirm'];

$year=$_POST['year'];

$course=$_POST['course'];

//email validation

$email_count="SELECT * FROM login WHERE email='$email'";
//echo $email_count;
$count_res= count_data($email_count);

//cheak count row

if ($count_res==0)
{
     //Password matching

  if($password==$confirm)
    {

$sql="INSERT INTO alumni(`full_name`,`address`,`gender`,`dob`,`age`,`blood`,`email`,`ph`,`password`,`confirm`,`year`,`course`)
 VALUES('$name','$address','$gender','$dob','$age','$blood','$email','$ph','$password','$confirm','$year','$course');";

//echo $sql;

$res=insert_data($sql);

if ($res==true)
{
    
    $usertype=3;
    $status=0;
    $sql3="INSERT INTO login(`email`,`password`,`usertype`,`status`) VALUES('$email','$password','$usertype','$status');";
   // echo $sql1;
    $res1=insert_data($sql3);
    //echo "SUCESS";
    ?>
    <script>
 
 let timerInterval
Swal.fire({
  icon:'success',
  title: 'Registration Completed',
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
    window.location.replace('../index.html');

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
  title: 'Failed login',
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
    window.location.replace('../pending.php');

  }
});
</script>


   <?php
    }
  }

    else
    { ?>

<script>
 
 let timerInterval
Swal.fire({
  icon:'error',
  title: 'Password miss match',
  html: 'Registartion failed',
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
    window.location.replace('../alumniregister.php');

  }
});
</script>
        
  <?php
  }
}

//email already exist

else
{ ?>

<script>
 
 let timerInterval
Swal.fire({
  icon:'error',
  title: 'Registration failed',
  html: 'Email address already exist',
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
    window.location.replace('../alumniregister.php');

  }
});
</script>
    
<?php
}

?>











































  










 

?>