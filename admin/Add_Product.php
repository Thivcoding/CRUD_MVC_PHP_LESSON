<?php 
      session_start();
      include './include/header.php';
      include './include/sidebar.php';
      include '../Controller/CategoryContoller.php';
      $categories = getCetegoryName();
?>
    <div class="container-fluid d-flex justify-content-end p-0">
        <div class="bg-light shadow-sm" style="width:80%;">
               <div class=" shadow-sm d-flex justify-content-between p-3 pt-4 pe-5 align-items-center">
                    <h2 class=" text-primary text-dark m-0  ps-4">Add Products</h2>
                    <div class=" d-flex align-items-center gap-3 fs-2">
                            <i class="bi bi-person-vcard-fill"></i>
                            <span class="text-primary fw-bold"><?php echo isset($_SESSION['u_name']) ? $_SESSION['u_name'] : 'Guest'; ?></span>
                    </div>
                </div>
              <div class=" container d-flex align-items-center justify-content-center py-3  px-5 " style="height: 87vh;">
                <form class="shadow-lg w-50 border-0 rounded-3 p-5 form" 
                        action="../Controller/ProductController/ProductController.php" 
                        method="POST" enctype="multipart/form-data">  

                        <!-- Name & Category -->
                        <div class="row">
                            <!-- Product Name -->
                            <div class="mb-2 col-6">
                                <label for="name" class="form-label">Product Name</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                    placeholder="Enter product name" required>
                            </div>

                            <!-- Category -->
                            <div class="mb-2 col-6">
                                <label for="category" class="form-label">Category</label>
                                <select class="form-select" name="category" required>
                                    <?php foreach($categories as $cate): ?>
                                        <option value="<?= $cate ?>"><?= $cate ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Price, Quantity -->
                        <div class="row">
                            <!-- Price -->
                            <div class="mb-2 col-6">
                                <label for="price" class="form-label">Price ($)</label>
                                <input type="number" step="0.01" class="form-control" id="price" 
                                    name="price" placeholder="Enter price" required>
                            </div>

                            <!-- Quantity -->
                            <div class="mb-2 col-6">
                                <label for="qty" class="form-label">Quantity</label>
                                <input type="number" class="form-control" id="qty" 
                                    name="qty" placeholder="Enter quantity" required>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="mb-2 ">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                        </div>

                        <!-- Image -->
                        <div class="mb-2">
                            <label for="image" class="form-label">Product Image</label>
                            <input class="form-control" type="file" id="image" name="image" required>
                        </div>

                        <!-- Description -->
                        <div class="mb-2">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="des" name="des" rows="2" 
                                    placeholder="Write product description..." required></textarea>
                        </div>

                        <!-- Submit -->
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-success btn-md" name="btnAdd">Add Product</button>
                        </div>
                    </form>

            </div>
        </div>
    </div>
    
<?php include './include/footer.php'?>