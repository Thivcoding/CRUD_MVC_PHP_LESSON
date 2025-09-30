<?php
    $server  = "localhost";
    $user    = "root";
    $pass    = "";       
    $db_name = "crud_php";

    $con = new mysqli($server, $user, $pass, $db_name);


    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }

    // echo "Connection to database is successfully";
?>
