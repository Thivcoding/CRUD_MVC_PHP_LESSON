<?php 
      session_start();
      include './include/header.php';
      include './include/sidebar.php';
      include '../Controller/CategoryContoller.php';
?>

 <div class="container-fluid d-flex justify-content-end p-0">
        <div  style="width:80%;">

               <div class="bg-light shadow-sm d-flex justify-content-between p-3 pt-4 pe-5 align-items-center">
                    <h2 class=" text-primary text-dark m-0  ps-4">Categorys List</h2>
                    <div class=" d-flex align-items-center gap-3 fs-2">
                            <i class="bi bi-person-vcard-fill"></i>
                            <span class="text-primary fw-bold"><?php echo isset($_SESSION['u_name']) ? $_SESSION['u_name'] : 'Guest'; ?></span>
                    </div>
                </div>

              <div class=" container py-5  px-5 ">
                    <table class="table w-100 table-bordered table-striped text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>#ID</th>
                                <th>Name</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php getCategory() ?>
                        </tbody>
                    </table>
              </div>
        </div>
    </div>
<?php include './include/footer.php';?>