<html>

<head>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <?php
    session_start();
    require("../../connect.php");

    // Function to generate OTP
    function generateOTP($length = 4)
    {
        $characters = '0123456789';
        $otp = '';

        for ($i = 0; $i < $length; $i++) {
            $otp .= $characters[random_int(0, strlen($characters) - 1)];
        }

        return $otp;
    }

   

    // Function to destroy the OTP session
    function destroyOTPSession()
    {
        unset($_SESSION['otp']);
        unset($_SESSION['otp_timestamp']);
    }

    if (isset($_POST['reset'])) {
        $e = $_POST["reemail"];
        $sql = "SELECT * FROM login where email='$e'";
        $result = count_data($sql);

        if ($result >= 1) {
            // If expired or not set, generate a new OTP
            $otp = generateOTP();
            $_SESSION['generated_otp'] = $otp;


            $to = $e;
            $subject = 'Reset Password';
            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers .= 'From: orione006@gmail.com' . "\r\n";
            $message = file_get_contents("../Forget/temp.php");
            $message = str_replace("{otp}", $otp, $message); // Load the HTML template
    
            if (mail($to, $subject, $message, $headers)) {
                ?>
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Email send Successfully!',
                    }).then((result) => {
                        // Add $e to the URL as a parameter
                        window.location.replace('../otp.php?email=<?php echo urlencode($e); ?>');

                    });
                </script>
                <?php
            } else {
                print_r(error_get_last());
                ?>
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Email Sent Failed',
                    }).then((result) => {
                        window.location.replace('../../login.php');
                    });
                </script>
                <?php
            }
        } else {
            ?>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Account doesn\'t exist!',
                }).then((result) => {
                    window.location.replace('../../login.php');
                });
            </script>
            <?php
        }

        // After processing, destroy the OTP session
        destroyOTPSession();
    }

    ?>
</body>

</html>