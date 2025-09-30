<?php 
    
    include '../Model/connection.php';
    include '../handle/Redirect.php';

    // Register Acc
    if(isset($_POST['btn_register'])){
        $name = htmlspecialchars($_POST['name']);
        $pass = $_POST['pass'];
        $c_pass = $_POST['c_pass'];
        
        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            exit('<div class="alert alert-danger">Email មិនត្រឹមត្រូវ ❌</div>');
        }
        
        $email = $_POST['email'];
        
        if($pass != $c_pass){
            die("Password និង Confirm Password មិនត្រូវគ្នាទេ ❌");
        }
        
        $hashPass = password_hash($pass,PASSWORD_BCRYPT);
        
        $insert_query = "INSERT INTO `users`(`name`, `email`, `pass`)
                         VALUES ('$name','$email' ,'$hashPass')";
        global $con;

       if ($con->query($insert_query)) {
        // បើ insert បានជោគជ័យ
            Redirect("../../login.php");
            
            exit(); // តែងតែដាក់ exit បន្ទាប់ពី header
        } else {
            // បើបរាជ័យ
            echo "Error: " . $con->error;
        }


    }

    function getUser($con_user) {
        session_start();
        $email = $_POST['email'];
        $pass = $_POST['pass'];

        // Query the user by email
        $select = "SELECT * FROM users WHERE `email` = '$email'";
        $res = $con_user->query($select);

        if($res && $res->num_rows > 0) { 
            $user = $res->fetch_assoc();

            
            if(password_verify($pass, $user['pass'])) {
                
                $_SESSION['isLogin'] = $email;
                $_SESSION['u_role'] = $user['role'];
                $_SESSION['u_name'] = $user['name'];

                Redirect("../../middleware/AuthMiddleware.php");
                
                exit(); 

            } else {
                echo "Incorrect password!";
            }
        } else {
            echo "Email not found!";
        }
    }


    if(isset($_POST['btn_login'])){

        global $con;

        getUser($con);

    }

?>