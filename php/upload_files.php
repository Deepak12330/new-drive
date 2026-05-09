<?php

require("db.php");
session_start();

$user_email = $_SESSION['users'];

/* File data */
$upload_file_name  = $_FILES['upload_files']['name'];
$upload_file_path  = $_FILES['upload_files']['tmp_name'];
$upload_file_size  = $_FILES['upload_files']['size'];

$newfilesize = round($upload_file_size / (1024 * 1024), 2);

/* Get user id */
$newData = "SELECT * FROM users WHERE email = '$user_email'";
$newDataquery = $db->query($newData);
$responseData = $newDataquery->fetch_assoc();

$user_id = $responseData['id'];

/* Folder path */
$folder = "../user_" . $user_id;

/* Create folder if not exists */
if (!file_exists($folder)) {
    mkdir($folder);
}

/* Final destination */
$destination = $folder . "/" . $upload_file_name;

/* Check file already exists */
if (file_exists($destination)) {

    echo "File already uploaded";

} else {

    /* Upload file */
    if (move_uploaded_file($upload_file_path, $destination)) {

        /* Check table exists */
        $check_table = $db->query("SHOW TABLES LIKE 'users_$user_id'");

        /* Create table if not exists */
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

        /* Insert file data */
        $insert = $db->query("
            INSERT INTO users_$user_id (file_name, file_size)
            VALUES ('$upload_file_name', '$newfilesize')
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