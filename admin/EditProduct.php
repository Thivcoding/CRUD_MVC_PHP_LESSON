<?php

    session_start();
    include './include/header.php';
    include './include/sidebar.php';
    include '../Model/connection.php';

    if (isset($_GET['pro_id'])) {
        global $con;

        $pro_id = $_GET['pro_id'];
        $edit_query = "SELECT * FROM `products` WHERE `pro_id` = $pro_id";
        $result = $con->query($edit_query);
        $product = $result->fetch_assoc();
        
    }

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
                    <form class="shadow-lg w-50      border-0 rounded-3 p-4 form" 
                            action="../Controller/ProductController/ProductController.php" 
                            method="POST" enctype="multipart/form-data">  

                            <!-- Name & Category -->
                            <div class="row">
                                <div class="mb-2 col-6">
                                    <label for="name" class="form-label">Product Name</label>
                                    <input type="text" value="<?= $product['name'] ?>" class="form-control" id="name" name="name" required>
                                </div>

                                <div class="mb-2 col-6">
                                    <label for="category" class="form-label">Category</label>
                                    <select class="form-select" name="category" required>
                                        <option value="<?= $product['category'] ?>"><?= $product['category'] ?></option>
                                    </select>
                                </div>
                            </div>

                            <!-- Price & Quantity -->
                            <div class="row">
                                <div class="mb-2 col-6">
                                    <label for="price" class="form-label">Price ($)</label>
                                    <input type="number" value="<?= $product['price'] ?>" step="0.01" class="form-control" id="price" name="price" required>
                                </div>

                                <div class="mb-2 col-6">
                                    <label for="qty" class="form-label">Quantity</label>
                                    <input type="number" value="<?= $product['qty'] ?>" class="form-control" id="qty" name="qty" required>
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="mb-3 col-6 p-0">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="1" <?= $product['status']==1 ? 'selected' : '' ?>>Active</option>
                                    <option value="0" <?= $product['status']==0 ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>

                            <!-- Image input & preview -->
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="form-label">Product Image</label>
                                    <input type="file" name="product_image" class="form-control">
                                    <input type="hidden" name="old_image" value="<?= $product['image'] ?>">
                                    <input type="hidden" name="pro_id" value="<?= $product['pro_id'] ?>">
                                </div>
                                <div class="col-6 d-flex align-items-center">
                                    <img src="../public/images/<?= $product['image'] ?>" 
                                        alt="Old Image" width="100" height="100" class="rounded shadow-sm">
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="mb-2">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="des" name="des" rows="2" required><?= $product['description'] ?></textarea>
                            </div>

                            <!-- Submit -->
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-warning btn-md" name="btnEditPro">
                                    Update Product
                                </button>
                            </div>
                        </form>


            </div>
        </div>
    </div>
    
<?php include './include/footer.php'?>