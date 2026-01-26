<?php

$debug_printing = true;

    $db_host = 'localhost';
    $db_user = 'root';
    $db_pass = '';
    $db_name = 'rolsa_technologies';

    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

    if ($conn->connect_error) {
        if ($debug_printing) {
            error_log("Could not connect to the database!" . $conn->connect_error);
        }
        die("Connection failed: " . $conn->connect_error);
    }
?>