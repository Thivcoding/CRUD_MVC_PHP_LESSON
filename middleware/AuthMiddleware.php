<?php 
    session_start();
    include '../handle/Redirect.php';

    if($_SESSION['u_role'] == 1){ // 1 = admin

        Redirect("../admin/index.php");
        
        exit();
    } else { // 0 = user
        
        Redirect("../index.php");

        exit();
    }
?>
