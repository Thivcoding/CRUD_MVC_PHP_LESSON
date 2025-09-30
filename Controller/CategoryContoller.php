<?php
    include __DIR__ . '/../Model/connection.php';
include __DIR__ . '/../MovieFile/MovieFile.php';
include __DIR__ . '/../handle/Redirect.php';

global $con;

// ========== Insert Category ==========
if(isset($_POST['save_category'])){
    $cate_name = htmlspecialchars($_POST['category_name']);
    $cate_slug = htmlspecialchars($_POST['category_slug']);
    $cate_des = htmlspecialchars($_POST['description']);

    $cate_image = MovieFile("category_image");
    $status = $_POST['status'];

    $insert_query = "INSERT INTO `categories`(`name`, `slug`, `description`, `image`, `status`) 
                     VALUES ('$cate_name','$cate_slug','$cate_des','$cate_image','$status')";

    if($con->query($insert_query)){
        echo '<script>alert("Category Insert Successfully 🥹❤️");</script>';
        Redirect("../admin/CategoryList.php");
    }else{
        echo '<script>alert("Category Insert Error hx bro ??");</script>';
        Redirect("../admin/Add_Category.php");
    }
}

// ========== Delete Category ==========
if(isset($_POST['btnDelete'])){
    $cate_id = $_POST['cate_id'];

    $delete_query = "DELETE FROM `categories` WHERE `cate_id` = '$cate_id'";
    if($con->query($delete_query)){
        echo '<script>alert("Category Deleted Successfully 🗑️");</script>';
        Redirect("../admin/CategoryList.php");
    }else{
        echo '<script>alert("Error deleting category ❌");</script>';
        Redirect("../admin/CategoryList.php");
    }
}

// ========== Edit Category ==========
if (isset($_POST['btnEdit'])) {
    $cate_id   = $_POST['cate_id']; // hidden input from form
    $cate_name = htmlspecialchars($_POST['category_name']);
    $cate_slug = htmlspecialchars($_POST['category_slug']);
    $cate_des  = htmlspecialchars($_POST['description']);
    $status    = $_POST['status'];

    // ចាប់រូបភាពចាស់ពី form (hidden input)
    $old_image = $_POST['old_image'];

    // ពិនិត្យថាមាន Upload រូបថ្មីឬអត់
    if (!empty($_FILES['category_image']['name'])) {
        // បើមានរូបថ្មី → Upload ថ្មី
        $cate_image = MovieFile("category_image");

        // Optional: delete old image from folder
        if (file_exists("../public/images/" . $old_image)) {
            unlink("../public/images/" . $old_image);
        }
    } else {
        // បើគ្មានរូបថ្មី → ទុករូបចាស់
        $cate_image = $old_image;
    }

    // UPDATE Query
    $update_query = "UPDATE `categories` 
                     SET `name`='$cate_name',
                         `slug`='$cate_slug',
                         `description`='$cate_des',
                         `image`='$cate_image',
                         `status`='$status'
                     WHERE `cate_id`='$cate_id'";

    if ($con->query($update_query)) {
            echo '<script>
                    alert("Category Updated Successfully 🥹❤️");
                    window.location.href="../admin/CategoryList.php";
                </script>';
        } else {
            echo '<script>
                    alert("Category Update Error hx bro ??");
                    window.location.href="../admin/Edit_Category.php?cate_id='.$cate_id.'";
                </script>';
        }
}

// ========== Get Category for Table ==========
function getCategory(){
    global $con;

    $select_category = "SELECT `cate_id`, `name`, `image`, `status`, `created_at` FROM `categories`";
    $result = $con->query($select_category);

    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            $statusText = $row['status'] == 1 ? "Active" : "Inactive";
            $statusBg   = $row['status'] == 1 ? "bg-success text-white" : "bg-secondary text-white";

            echo '
                <tr class="align-middle">
                    <td>'.$row['cate_id'].'</td>
                    <td>'.$row['name'].'</td>
                    <td><img src="../public/images/'.$row['image'].'" class="rounded-circle" width="60" height="60" alt="Category Image"></td>
                    <td>
                        <button class="'.$statusBg.' text-center btn p-0 px-2">'.$statusText.'</button>
                    </td>
                    <td>'.$row['created_at'].'</td>
                    <td>
                        <a href="../admin/EditCategory.php?cate_id='.$row['cate_id'].'" class="btn mx-2 btn-warning">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form method="post" action="" style="display:inline;">
                            <input type="hidden" value="'.$row['cate_id'].'" name="cate_id"/>
                            <button type="submit" class="btn mx-2 btn-danger" name="btnDelete" 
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

// ========== Get Category Names ==========
function getCetegoryName(){
    global $con;
    $categories = [];

    $select_category = "SELECT `name` FROM `categories`";
    $res_name = $con->query($select_category);

    if($res_name->num_rows > 0){
        while($row = $res_name->fetch_assoc()){
            $categories[] = $row['name'];
        }
    }
    return $categories; // empty array if no categories
}

function getCardCategory(){
    global $con;

    $getData_query = "SELECT * FROM `categories` WHERE `status` = 1";
    $result = $con->query($getData_query);

    if($result->num_rows > 0){
        echo '<div class="row">'; // row container for cards

        while($row = $result->fetch_assoc()){
            echo '
                <div class="col-md-3 mb-4">
                    <div class="card  border- rounded">
                        <img src="./public/images/'.$row['image'].'" class="card-img-top p-3" alt="'.$row['name'].'" style="height:180px; object-fit:cover;">
                        <div class="card-body">
                            <h5 class="card-title">'.$row['name'].'</h5>
                            <p class="card-text">'.$row['description'].'</p>
                            <a href="CardProduct.php?slug='.$row['slug'].'" class="btn btn-primary btn-sm">View More</a>
                        </div>
                    </div>
                </div>
            ';
        }

        echo '</div>'; // close row
    }
}


?>
