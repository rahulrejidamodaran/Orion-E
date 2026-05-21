<?php
session_start();
?>
<html>
    <head>
    <script type="text/javascript" src="swal/jquery.min.js"></script>
    <script type="text/javascript" src="swal/bootstrap.min.js"></script>
    <script type="text/javascript" src="swal/sweetalert2@11.js"></script>
</head>
</body>

<?php

require '../connect.php';


$email=$_POST['email'];
//echo "$A<br>";
$password=$_POST['password'];
//echo "$B<br>";

$login1="SELECT * FROM login WHERE email='$email' and password='$password'";
$res= count_data($login1);

$_SESSION['email']=$email;

//echo "$_SESSION[email]";
if($res>0)
{
    $sql2="SELECT * from login where email='$email'";
    $data=select_data($sql2);
    $row=mysqli_fetch_assoc($data);

    // echo $row['usertype'];

    if($row['usertype']==0)
    
    {
        ?>
            <script>
                Swal.fire({
                    icon: 'success',
                    text: 'Admin login succesfull',
                    didClose: () => {
                        window.location.replace('../admin/index.php');
                    }
                });
            </script>
            <?php
    }

     if($row['usertype']==1)
    {
        if($row['status']==1)
        {
            ?>
            <script>
                Swal.fire({
                    icon: 'success',
                    text: 'Student Login Successful',
                    didClose: () => {
                        window.location.replace('../student/index.php');
                    }
                });
            </script>
            <?php
        }

elseif ($row['status']==0)
{?>
<script>
                Swal.fire({
                    icon: 'success',
                    text: 'Waiting for admin approval',
                    didClose: () => {
                        window.location.replace('../index.html');
                    }
                });
            </script>
            <?php
    
}
elseif ($row['status']==-1)
{
    ?>
<script>
                Swal.fire({
                    icon: 'error',
                    text: 'user has been rejected by the admin',
                    didClose: () => {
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
                Swal.fire({
                    icon: 'info',
                    text: 'user is been suspended by the admin',
                    didClose: () => {
                        window.location.replace('../index.html');
                    }
                });
            </script>
            <?php
    
}

       
    }

    else if($row['usertype']==2)
    {
       
        if($row['status']==1)
        {
            
    ?>
    <script>
                    Swal.fire({
                        icon: 'success',
                        text: 'Teacher Login Successful',
                        didClose: () => {
                            window.location.replace('../teacher/index.php');
                        }
                    });
                </script>
                <?php

           
        }

elseif ($row['status']==0)
{
  
  
    ?>
<script>
                Swal.fire({
                    icon: 'success',
                    text: 'waiting for admin approval',
                    didClose: () => {
                        window.location.replace('../index.html');
                    }
                });
            </script>
            <?php
  
  
}
elseif ($row['status']==-1)
{

    ?>
<script>
                Swal.fire({
                    icon: 'error',
                    text: 'user has been rejected by the admin',
                    didClose: () => {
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
                    Swal.fire({
                        icon: 'info',
                        text: 'user is been suspended by the admin',
                        didClose: () => {
                            window.location.replace('../index.html');
                        }
                    });
                </script>
                <?php
        
}


    }
    else if($row['usertype']==3)
    {
        // echo "Alumni" ;

        if($row['status']==1)
        {

            ?>
            <script>
                            Swal.fire({
                                icon: 'success',
                                text: 'Alumni Login Successful',
                                didClose: () => {
                                    window.location.replace('../alumni/index.php');
                                }
                            });
                        </script>
                        <?php



            
        }

elseif ($row['status']==0)
{

    ?>
<script>
                Swal.fire({
                    icon: 'success',
                    text: 'waiting for admin approval',
                    didClose: () => {
                        window.location.replace('../index.html');
                    }
                });
            </script>
            <?php

    
}
elseif ($row['status']==-1)
{

    ?>
<script>
                Swal.fire({
                    icon: 'error',
                    text: 'user has been rejected by the admin',
                    didClose: () => {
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
                Swal.fire({
                    icon: 'info',
                    text: 'user is been suspended by the admin',
                    didClose: () => {
                        window.location.replace('../index.html');
                    }
                });
            </script>
            <?php
  
  
  
  
    
}
    }

   
    }
    else
    { ?>

      <script>
                Swal.fire({
                    icon: 'error',
                    text: 'Invalid User',
                    didClose: () => {
                        window.location.replace('../index.html');
                    }
                });
            </script>

     <?php   
    }

?>
</body>
</html>
