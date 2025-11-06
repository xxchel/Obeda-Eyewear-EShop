<?php
require_once __DIR__ . '/db.php'; // Safe include path and session init

// 🟦 Display all products by category (secure version)
function displayProductsByCateg($categ)
{
    global $conn;

    if (!$conn) {
        echo "Database connection not established.";
        return;
    }

    // Prepared statement to avoid SQL injection
    $query = "SELECT * FROM products WHERE category = ?";
    $stmt = mysqli_prepare($conn, $query);

    if (!$stmt) {
        error_log("MySQL Prepare failed: " . mysqli_error($conn));
        echo "Error loading products.";
        return;
    }

    mysqli_stmt_bind_param($stmt, "s", $categ);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    echo "<script>console.log('Category: $categ');</script>";

    while ($row = mysqli_fetch_assoc($result)) {
        $prod_name = htmlspecialchars($row['prod_name']);
        $price = htmlspecialchars($row['price']);
        $desc = htmlspecialchars($row['description']);
        $stock = htmlspecialchars($row['stock']);
        $img = htmlspecialchars("img/products/{$row['category']}/{$row['img']}");

        echo <<<HTML
            <div class="Vision-item">
                <img src="$img.jpg" class="vision-img" alt="$prod_name" style="width:200px;height:200px;">
                <p class="vis-tag">$prod_name<span style="margin-left: 50px;">₱$price</span></p>
                <div class="text-center">
                    <a href="product-page.php?name=$prod_name" class="btn btn-secondary w-70">View</a>
                </div>
            </div>
            <script>console.log("Displaying: $prod_name");</script>
        HTML;
    }

    mysqli_stmt_close($stmt);
}


// 🟩 Display Featured Products (random 3)
function displayFeaturedProducts()
{
    global $conn;

    if (!$conn) {
        echo "Database connection not established.";
        return;
    }

    $query = "SELECT * FROM products ORDER BY RAND() LIMIT 3";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        error_log("MySQL Query failed: " . mysqli_error($conn));
        echo "Error loading featured products.";
        return;
    }

    while ($row = mysqli_fetch_assoc($result)) {
        $prod_name = htmlspecialchars($row['prod_name']);
        $price = htmlspecialchars($row['price']);
        $img = htmlspecialchars($row['img']);

        echo <<<HTML
            <div class="col-md-4">
                <div class="card h-50">
                    <img src="img/products/{$row['category']}/$img.jpg" class="card-img-top" alt="$prod_name">
                    <div class="card-body">
                        <h5 class="card-title">$prod_name</h5>
                        <p class="card-text">₱$price</p>
                        <a href="product-page.php?name=$prod_name" class="btn btn-secondary w-100">View</a>
                    </div>
                </div>
            </div>
        HTML;
    }
}
