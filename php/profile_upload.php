<?php

require("db.php");
session_start();

$user_email = $_SESSION['users'];

$username_fetch = "SELECT * FROM users WHERE email = '$user_email'";
$response = $db->query($username_fetch);
$array = $response->fetch_assoc();

$user_id = $array['id'];

$profile_name = $_FILES['profile_pic']['name'];
$profile_path = $_FILES['profile_pic']['tmp_name'];
$upload_file_size = $_FILES['profile_pic']['size'];

$newfilesize = round($upload_file_size / (1024 * 1024), 2);

$folder = "../user_" . $user_id;

/* folder create */
if (!file_exists($folder)) {
    mkdir($folder);
}

$destination = $folder . "/" . $profile_name;

/* check file already exists */
if (file_exists($destination)) {

    echo "File already uploaded";

} else {

    if (move_uploaded_file($profile_path, $destination)) {

        /* table check */
        $check_table = $db->query("SHOW TABLES LIKE 'users_$user_id'");

        /* create table if not exists */
        if ($check_table->num_rows == 0) {

            $create_table = $db->query("
                CREATE TABLE users_$user_id (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    file_name VARCHAR(255),
                    file_size FLOAT
                )
            ");

            if (!$create_table) {
                die("Table creation failed");
            }
        }

        /* insert data */
        $insert = $db->query("
            INSERT INTO users_$user_id (file_name, file_size)
            VALUES ('$profile_name', '$newfilesize')
        ");

        if ($insert) {
            echo "success";
        } else {
            echo "Insert failed";
        }

    } else {

        echo "File upload failed";

    }
}

?>