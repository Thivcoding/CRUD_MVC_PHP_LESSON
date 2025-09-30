<style>
    /* Sidebar background gradient */
    .sidebar {
        background: linear-gradient(180deg, #4e73df 0%, #224abe 100%);
        color: #fff;
    }

    /* Hover Effect */
    .sidebar li:hover {
        background-color: rgba(255, 255, 255, 0.15) !important;
        border-radius: 8px;
        transition: .3s ease-in-out;
    }
    .sidebar li:hover > a {
        color: #f8f9fc !important;
        transition: .3s ease-in-out;
    }

    /* Active Effect */
    .sidebar li.active {
        background-color: rgba(255, 255, 255, 0.25) !important;
        border-radius: 8px;
    }
    .sidebar li.active > a {
        color: #fff !important;
        font-weight: bold;
    }

    /* Link style */
    .sidebar a {
        text-decoration: none;
        display: block;
    }
</style>

<?php 
    // កំណត់ Page Active
    $current_page = basename($_SERVER['PHP_SELF']); 
?>

<div class="vh-100 shadow-sm fixed-top sidebar p-0" style="width: 20%;">
    <h2 class="text-white text-center m-0 border-bottom border-light py-4">Admin Dashboard</h2>
    <ul class="navbar-nav px-2">
        <li class="p-3 my-1 fw-bold <?= ($current_page == 'index.php') ? 'active' : '' ?>">
            <a class="nav-link fs-5 text-white d-flex align-items-center gap-2" href="./index.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li class="p-3 my-1 fw-bold <?= ($current_page == 'Add_Category.php') ? 'active' : '' ?>">
            <a class="nav-link fs-5 text-white d-flex align-items-center gap-2" href="./Add_Category.php">
                <i class="bi bi-plus-square"></i> Add Category
            </a>
        </li>
        <li class="p-3 my-1 fw-bold <?= ($current_page == 'CategoryList.php') ? 'active' : '' ?>">
            <a class="nav-link fs-5 text-white d-flex align-items-center gap-2" href="./CategoryList.php">
                <i class="bi bi-card-list"></i> Category List
            </a>
        </li>
        <li class="p-3 my-1 fw-bold <?= ($current_page == 'Add_Product.php') ? 'active' : '' ?>">
            <a class="nav-link fs-5 text-white d-flex align-items-center gap-2" href="./Add_Product.php">
                <i class="bi bi-plus-circle"></i> Add Product
            </a>
        </li>
        <li class="p-3 my-1 fw-bold <?= ($current_page == 'ProductList.php') ? 'active' : '' ?>">
            <a class="nav-link fs-5 text-white d-flex align-items-center gap-2" href="./ProductList.php">
                <i class="bi bi-box-seam"></i> Product List
            </a>
        </li>
    </ul>

    <div class="p-4 mt-3">
        <a href="../logout.php" 
           class="btn btn-danger rounded-3 fs-5 px-4 w-100 d-flex align-items-center justify-content-center gap-2"
           onclick="return confirm('Are you sure you want to logout?');">
           <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</div>

