<?php 
      session_start();
      include './include/header.php';
      include './include/sidebar.php';

?>
    <div class="container-fluid d-flex justify-content-end p-0">
        <div class="bg-light shadow-sm" style="width:80%;">

               <div class="bg-light shadow-sm d-flex justify-content-between p-3 pt-4 pe-5 align-items-center">
                    <h2 class=" text-primary text-dark m-0  ps-4">Add Categorys</h2>
                    <div class=" d-flex align-items-center gap-3 fs-2">
                            <i class="bi bi-person-vcard-fill"></i>
                            <span class="text-primary fw-bold"><?php echo isset($_SESSION['u_name']) ? $_SESSION['u_name'] : 'Guest'; ?></span>
                    </div>
                </div>

              <div class=" container d-flex justify-content-center align-items-center py-3  px-5 " style="height: 87vh;">
                <form action="../Controller/CategoryContoller.php" method="POST" enctype="multipart/form-data" 
                        class="shadow-lg w-50 border-0 rounded-3 p-5">

                        <!-- Category Name & Slug -->
                        <div class="row">
                            <div class="mb-3 col-6">
                                <label class="form-label">Category Name</label>
                                <input type="text" name="category_name" class="form-control" placeholder="Enter category name..." required>
                            </div>

                            <div class="mb-3 col-6">
                                <label class="form-label">Category Slug</label>
                                <input type="text" name="category_slug" class="form-control" placeholder="Enter category slug...">
                            </div>
                        </div>

                        <div class="mb-3 ">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Write category description..."></textarea>
                        </div>

                        <!-- Category Image & Status -->
                        <div class="mb-3 ">
                                <label class="form-label">Category Image</label>
                                <input type="file" name="category_image" class="form-control">
                        </div>

                        <!-- Submit -->
                        <div class="d-flex justify-content-end py-1">
                            <button type="submit" name="save_category" class="btn btn-primary">Save Category</button>
                        </div>
                    </form>


            </div>
        </div>
    </div>
    
<?php include './include/footer.php'?>
