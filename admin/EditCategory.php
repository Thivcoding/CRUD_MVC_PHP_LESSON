<?php

    session_start();
    include './include/header.php';
    include './include/sidebar.php';
    include '../Model/connection.php';

    if (isset($_GET['cate_id'])) {
        global $con;

        $cate_id = $_GET['cate_id'];

        $edit_query = "SELECT * FROM `categories` WHERE `cate_id` = $cate_id";

        $result = $con->query($edit_query);

        $category = $result->fetch_assoc();
        
    }


    
?>

<div class="container-fluid d-flex justify-content-end p-0">
        <div class="bg-light shadow-sm" style="width:80%;">

               <div class="bg-light shadow-sm d-flex justify-content-between p-3 pt-4 pe-5 align-items-center">
                    <h2 class=" text-primary text-dark m-0  ps-4">Edit Categorys</h2>
                    <div class=" d-flex align-items-center gap-3 fs-2">
                            <i class="bi bi-person-vcard-fill"></i>
                            <span class="text-primary fw-bold"><?php echo isset($_SESSION['u_name']) ? $_SESSION['u_name'] : 'Guest'; ?></span>
                    </div>
                </div>

              <div class=" container d-flex justify-content-center py-3  px-5 ">
                <form action="../Controller/CategoryContoller.php" method="POST" enctype="multipart/form-data" 
                            class="shadow-lg w-50 border-0 rounded-3 p-5">

                            <!-- Category Name & Slug -->
                            <div class="row">
                                <div class="mb-3 col-6">
                                    <label class="form-label">Category Name</label>
                                    <input type="text" name="category_name" value="<?= $category['name'] ?>" 
                                        class="form-control" placeholder="Enter category name..." required>
                                </div>

                                <div class="mb-3 col-6">
                                    <label class="form-label">Category Slug</label>
                                    <input type="text" name="category_slug" value="<?= $category['slug'] ?>" 
                                        class="form-control" placeholder="Enter category slug...">
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="mb-3 p-0">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="1" <?= $category['status'] == 1 ? 'selected' : '' ?>>Active</option>
                                    <option value="0" <?= $category['status'] == 0 ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Write category description..."><?= $category['description'] ?></textarea>
                            </div>

                            <!-- Category Image & Old Image -->
                            <div class="row">
                                <div class="mb-3 col-6">
                                    <!-- choose new image -->
                                    <label class="form-label">Category Image</label>
                                    <input type="file" name="category_image" class="form-control">
                                    <!-- hidden id & old image -->
                                    <input type="hidden" name="cate_id" value="<?= $category['cate_id'] ?>">
                                    <input type="hidden" name="old_image" value="<?= $category['image'] ?>">
                                </div>
                                <div class="mb-3 col-6 d-flex align-items-center">
                                    <!-- show old image -->
                                    <img src="../public/images/<?= $category['image'] ?>" alt="Old Image" width="100" height="100" class="rounded shadow-sm">
                                </div>
                            </div>   

                            <!-- Submit -->
                            <div class="d-flex justify-content-end py-2">
                                <button type="submit" name="btnEdit" class="btn btn-primary">Save Category</button>
                            </div>
                    </form>
            </div>
        </div>
    </div>
    
<?php include './include/footer.php'?>