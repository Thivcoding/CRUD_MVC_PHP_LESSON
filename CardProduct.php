<?php 
// include database connection
include './Model/connection.php'; 
include './include/header.php';
include './navbar.php';

// include ProductController function
function getCardProduct($slug) {
    global $con;

    // Query products joined with category to get category name
    $query = "SELECT p.*, c.name AS category_name 
              FROM products p 
              JOIN categories c ON p.cate_id = c.cate_id 
              WHERE c.slug = '$slug'";

    $result = $con->query($query);

    if($result->num_rows > 0){
        echo '<div class="row">';
        while($row = $result->fetch_assoc()){
            echo '
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm border-0 rounded-3 product-card">
                    <div class="position-relative">
                        <img src="./public/images/'.$row['image'].'" class="card-img-top rounded-top" alt="'.$row['name'].'" style="height:180px; object-fit:cover;">
                        <span class="badge bg-success position-absolute top-0 start-0 m-2">New</span>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">'.$row['name'].'</h5>
                        <p class="card-text text-muted mb-1"><strong>Category:</strong> '.$row['category_name'].'</p>
                        <p class="card-text text-danger fw-bold mb-1"><strong>Price:</strong> $'.$row['price'].'</p>
                        <p class="card-text mb-2"><strong>Qty:</strong> '.$row['qty'].'</p>
                        <p class="card-text text-truncate mb-3">'.substr($row['description'],0,60).'...</p>
                        <a href="productDetail.php?id='.$row['pro_id'].'" class="btn btn-primary btn-sm mt-auto">View Details</a>
                    </div>
                </div>
            </div>

';
        }
        echo '</div>';
    } else {
        echo '<p>No products found in this category.</p>';
    }
}
?>

    <div class="container my-5">
        <h2 class="mb-4">Products</h2>
        <?php 
            if(isset($_GET['slug'])){
                getCardProduct($_GET['slug']); 
            } else {
                echo '<p>No category selected.</p>';
            }
        ?>
    </div>

<?php include './include/footer.php';?>
