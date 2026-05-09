<?php

session_start();
    require("db.php");
    $otp = $_POST['otp'];
    $otp_email = $_POST['otp_email'];



    $check = $db->query("SELECT * FROM users WHERE email = '$otp_email' AND otp = '$otp'");

   if($check->num_rows > 0)
{
    // echo "success";

    $update = $db->query("UPDATE users SET status = 1 WHERE email = '$otp_email'");

    if($update)
    {
        echo "success";

$_SESSION['users'] = $otp_email;


    }
    else
    {
        echo "failed";
    }
}
else
{
    echo "failed";
}

?>