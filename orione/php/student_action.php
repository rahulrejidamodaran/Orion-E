<html>
    <head>
    <script type="text/javascript" src="swal/jquery.min.js"></script>
    <script type="text/javascript" src="swal/bootstrap.min.js"></script>
    <script type="text/javascript" src="swal/sweetalert2@11.js"></script>
</head>
</body>

<?php
session_start();

require '../connect.php';


$name =$_POST['full_name'];
//echo "$A<br>";
$address=$_POST['address'];
//echo "$B<br>";
$gender= $_POST['gender'];
//echo "$C<br>";
$dob =$_POST['dob'];
//echo "$D<br>";
$blood =$_POST['blood'];
//echo "$E<br>";
$email=$_POST['email'];

$ph=$_POST['phone'];

$password = $_POST['password'];

$confirm= $_POST['confirm'];

$course = $_POST['course'];

$sem= $_POST['sem'];

$admno= $_POST['admno'];
//echo"admission number is this :$admno<br>";


//admission validation
$admission="SELECT * FROM student where admno='$admno'";
//echo $admission;

$count_result= count_data($admission);
//echo"count result is this: $count_result";

//email validation

$email_count = "SELECT * FROM login WHERE email='$email'";

$count_res = count_data($email_count);


//cheak count row

if ($count_res == 0) 
 {
    
//cheak admission no.
    if($count_result==0)
    {
//Password matching
    if ($password == $confirm) 
    {


        $sql = "INSERT INTO student(`full_name`,`address`,`gender`,`dob`,`blood`,`email`,`phone`, `password`,`confirm`,`course`,`semester`,`admno`)
         VALUES('$name','$address','$gender','$dob','$blood','$email','$ph','$password','$confirm','$course','$sem','$admno');";
       // echo $sql;


        $res = insert_data($sql);
        

        if ($res == true) 
        {

            $usertype = 1;
            $status = 0;
            $sql1 = "INSERT INTO login(`email`,`password`,`usertype`,`status`) VALUES('$email','$password','$usertype','$status');";
            // echo $sql1;
            $res1 = insert_data($sql1);
            
           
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
             
      
 else  {  
 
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
    window.location.replace('../studentregister.php');

  }
});
</script>



     <?php      
        
 
    }
  }
    else 
    {
        ?>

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
    window.location.replace('../studentregister.php');

  }
});
</script>
        
   
   <?php }
   
  }


else 
{ ?>

<script>
 
 let timerInterval
Swal.fire({
  icon:'error',
  title: 'Registration failed',
  html: 'Admission no. already exist',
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
    window.location.replace('../studentregister.php');

  }
});
</script>
   <!-- echo "registration failed, email address already exist";-->

    <?php

}
 }
else{
  
?>

<script>
 
 let timerInterval
Swal.fire({
  icon:'error',
  title: 'Registration failed',
  html: 'Email already exist',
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
    window.location.replace('../studentregister.php');

  }
});
</script>
<?php
}

?>


























































