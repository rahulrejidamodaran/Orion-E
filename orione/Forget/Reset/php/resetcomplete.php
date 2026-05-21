<html>
 <head>
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
 </head>   

    <?php
    require('../../../connect.php');
    $email =$_POST['email'];
   
        $pass=$_POST["password"];
        $cppass=$_POST["cpassword"];
        $sql = "SELECT * FROM login WHERE email ='$email'";
       
            $res = select_data($sql);
            $row = mysqli_fetch_assoc($res);
            $type = $row['usertype'];

            if ($pass == $cppass)
            {
                if($type==1)
                {

        $sql1 = "UPDATE student  SET password='$pass',confirm='$cppass' where email ='$email'";
        $up=update_data($sql1);

        $sql2 ="UPDATE login SET password='$pass' where email='$email'";
        $upw=update_data($sql2);
        }
    

    elseif($type==2)
    {

$sql3 = "UPDATE teacher  SET password='$pass',confirm='$cppass' where email ='$email'";
$q=update_data($sql3);

$sql4 ="UPDATE login SET password='$pass' where email='$email'";
$w=update_data($sql4);
    
}

elseif($type==3)
{

$sql5 = "UPDATE alumni  SET password='$pass',confirm='$cppass' where email ='$email'";
$e=update_data($sql5);

$sql6 ="UPDATE login SET password='$pass' where email='$email'";
$r=update_data($sql6);
 }

                
    ?>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Updated Successfully!',
                }).then((result) => {
                    window.location.replace('../../../index.html');
                })
            </script>
        <?php
        } else {
        ?>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Password Mismatch!',
                }).then((result) => {
                    window.location.replace('../../index.html');
                })
            </script>
            <?php
        }
   
    ?>
</body>

</html>