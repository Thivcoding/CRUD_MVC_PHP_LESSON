<?php 
    include '../Model/connection.php';
    include '../handle/Redirect.php';
    include '../MovieFile/MovieFile.php';
    global $con;

    // add product
    if(isset($_POST['btnAdd'])){
        $name        = htmlspecialchars($_POST['name']);
        $price       = $_POST['price'];
        $qty         = $_POST['qty'];
        $category    = htmlspecialchars($_POST['category']); // category name
        $image       = MovieFile("image");
        $description = $_POST['des'];
        $status      = $_POST['status']; // optional

        // ទាញ cate_id ពី category name
        $cate_result = $con->query("SELECT cate_id FROM categories WHERE name='$category' LIMIT 1");

        if($cate_result && $cate_result->num_rows > 0){
            $cate_row = $cate_result->fetch_assoc();
            $cate_id = $cate_row['cate_id'];

            // Insert product
            $pro_insert = "INSERT INTO products(name, price, qty, category, cate_id, image, description, status)
                        VALUES ('$name','$price','$qty','$category','$cate_id','$image','$description','$status')";

            if($con->query($pro_insert)){
                echo '<script>alert("Insert Product Successfully 👏🏽👏🏽")</script>';
                Redirect("../../admin/ProductList.php");
            } else {
                echo '<script>alert("Insert Product Failed ❌")</script>';
            }

        } else {
            echo '<script>alert("Category not found ❌")</script>';
        }
    }

    // ========== Delete Category ==========
    if(isset($_POST['btnEdit'])){
        $pro_id = $_POST['pro_id'];

        $delete_query = "DELETE FROM `products` WHERE `pro_id` = '$pro_id'";
        if($con->query($delete_query)){
            echo '<script>alert("Product Deleted Successfully 🗑️");</script>';
            Redirect("../admin/ProductList.php");
        }else{
            echo '<script>alert("Error deleting Product ❌");</script>';
            Redirect("../admin/ProductList.php");
        }
    }

    // ========== Edit Product ==========
    if (isset($_POST['btnEditPro'])) {
        $pro_id = $_POST['pro_id']; // hidden input in form

        $name        = htmlspecialchars($_POST['name']);
        $price       = $_POST['price'];
        $qty         = $_POST['qty'];
        $category    = $_POST['category'];
        $description = $_POST['des'];
        $status = $_POST['status'];

        // ចាប់រូបចាស់ពី hidden input
        $old_image   = $_POST['old_image'];

        // ពិនិត្យថាមាន upload រូបថ្មីឬអត់
        if (!empty($_FILES['image']['name'])) {
            $image = MovieFile("product_image");

            // optional: delete old image
            if (file_exists("../../public/images/" . $old_image)) {
                unlink("../../public/images/" . $old_image);
            }
        } else {
            $image = $old_image;
        }

        // UPDATE query
        $pro_update = "UPDATE `products`
                    SET `name`='$name',
                        `price`='$price',
                        `qty`='$qty',
                        `category`='$category',
                        `image`='$image',
                        `description`='$description',
                        `status`=$status
                    WHERE `pro_id`='$pro_id'";

        if ($con->query($pro_update)) {
            echo '<script>
                    alert("Product Updated Successfully 🎉");
                    window.location.href="../../admin/ProductList.php";
                </script>';
        } else {
            echo '<script>
                    alert("Product Update Failed 😢");
                    window.location.href="../../admin/Edit_Product.php?pro_id='.$pro_id.'";
                </script>';
        }
    }


    // get product
    function getProduct(){
        global $con;

        $select_Product = "SELECT `pro_id`, `name`, `image`, `status`, `created_at` FROM `products`";
        $result = $con->query($select_Product);

        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){

                // Convert status to readable text
                $statusText = $row['status'] == 1 ? "Active" : "Inactive";
                $statusBg = $row['status'] == 1 ? "bg-success text-white" : "bg-secondary text-white";

                echo '
                    <tr class="align-middle">
                        <td>'.$row['pro_id'].'</td>
                        <td>'.$row['name'].'</td>
                        <td><img src="../public/images/'.$row['image'].'" class="rounded-circle" width="60" height="60" alt="Product Image"></td>
                        <td>
                            <button class="'.$statusBg.' text-center btn p-0 px-2">'.$statusText.'</button>
                        </td>
                        <td>'.$row['created_at'].'</td>
                        <td>
                            <a href="../admin/EditProduct.php?pro_id='.$row['pro_id'].'" class="btn mx-2 btn-warning">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form method="post" action="" style="display:inline;">
                                <input type="hidden" value="'.$row['pro_id'].'" name="pro_id"/>
                                <button type="submit" name="btnEdit" class="btn mx-2 btn-danger"
                                    onclick="return confirm(\'Are you sure you want to delete this category ?\');">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                ';
            }

        }
    }

?>