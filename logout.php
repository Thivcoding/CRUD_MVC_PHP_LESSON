<?php
    session_start();

    // កំណត់ session ទាំងអស់សំរាប់លុប
    session_unset();

    // បញ្ចប់ session
    session_destroy();

    // Redirect ទៅ login page
    header("Location: login.php");
    exit();

?>
