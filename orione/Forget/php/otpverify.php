
<?php
    session_start();

    ?>
    <html>

<head>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <?php
    $userotp=$_POST['userotp'];
    //echo $userotp;
   
   // Check if the OTP is set in the session
if (isset($_SESSION['generated_otp'])) {
    $otp = $_SESSION['generated_otp'];
    require("../../connect.php");

    // Retrieve the email from the form
    $email = isset($_POST['email']) ? urldecode($_POST['email']) : '';

    
    if ($otp == $userotp) {
        session_destroy();
        ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'OTP Verified Successfully',
            }).then((result) => {
                window.location.replace('../Reset/resetpass.php?email=<?php echo urlencode($email); ?>');
            });
        </script>
        <?php
    } else {
        ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Incorrect OTP',
            }).then((result) => {
                window.location.replace('../otp.php?email=<?php echo urlencode($email); ?>');
            });
        </script>
        <?php
    }
} else {
    // Handle the case where OTP is not set in the session
    echo "OTP not set in session.";
}

 
    
    ?>
</body>

</html>
