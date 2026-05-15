<?php

	
	require("db.php");
		$username = $_POST['username'];
		$email = $_POST['email'];
		$password = $_POST['password'];


		$pattern = "1234567890";
        $length = strlen($pattern) -1;
        $otp = [];


        for($i=0;$i<6;$i++)
        {
            $otp_index = rand(0,$length);
            $otp[] = $pattern[$otp_index];
        }

        $otp_f = implode($otp);



        $store = $db->query("INSERT INTO users(name,email,pass,otp)
        						VALUES('$username','$email','$password','$otp_f')

        	");
        if($store)
        {
        	echo "success";
        }
        else
        {
        	echo "failed";
        }

       



		
		
?>