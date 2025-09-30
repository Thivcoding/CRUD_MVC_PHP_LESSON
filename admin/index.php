<?php 
      session_start();
      include '../handle/Redirect.php';
      
      if(empty($_SESSION['isLogin'])){
            Redirect("../login.php");
      }

      if($_SESSION['u_role'] != 1 ){
            Redirect("../index.php");
      }

      include './include/header.php';
      ?>
      <div class="container-fluid d-flex justify-content-end p-0">
            <div class="bg-light shadow-sm d-flex justify-content-between p-3 pt-4 pe-5 align-items-center" style="width:80%;">
                  <h2 class=" text-primary text-dark m-0  ps-4">Admin Panel</h2>
                  <div class=" d-flex align-items-center gap-3 fs-2">
                        <i class="bi bi-person-vcard-fill"></i>
                        <span class="text-primary fw-bold"><?php echo isset($_SESSION['u_name']) ? $_SESSION['u_name'] : 'Guest'; ?></span>
                  </div>
            </div>
      </div>
<?php
      include './include/sidebar.php';
      include './include/footer.php' 


?>


