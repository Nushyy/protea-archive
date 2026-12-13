<?php include '../website/includes/header.php'; ?>
<?php include 'C:\xampp\htdocs\protea_archive\includes\db.php'; ?>

<div class="container flex-grow-1 mt-4">

    <p class="hhome">All Products</p>

    <!-- FILTER FORM -->
    <form method="GET" class="row g-2 mt-3 mb-4">

        <!-- SEARCH -->
        <div class="col-md-3">
            <input type="text" name="search" class="form-control"
                placeholder="Search products..."
                value="<?php echo $_GET['search'] ?? ''; ?>">
        </div>

        <!-- CATEGORY (FIXED FK VERSION) -->
        <div class="col-md-2">
            <select name="category" class="form-control">
                <option value="">All Categories</option>

                <?php
                $cat = mysqli_query($conn, "SELECT * FROM categories");
                while($c = mysqli_fetch_assoc($cat)):
                    $selectedCat = $_GET['category'] ?? '';
                ?>
                    <option value="<?php echo $c['category_id']; ?>"
                        <?php if($selectedCat == $c['category_id']) echo 'selected'; ?>>
                        <?php echo $c['category_name']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- CONDITION -->
        <div class="col-md-2">
            <select name="condition" class="form-control">
                <option value="">All Conditions</option>
                <option value="New">New</option>
                <option value="Like New">Like New</option>
                <option value="Good">Good</option>
                <option value="Fair">Fair</option>
            </select>
        </div>

        <!-- SORT -->
        <div class="col-md-3">
            <select name="sort" class="form-control">
                <option value="">Sort By</option>
                <option value="az">A - Z</option>
                <option value="za">Z - A</option>
                <option value="low">Price: Low to High</option>
                <option value="high">Price: High to Low</option>
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-dark w-100">Filter</button>
        </div>

    </form>

    <div class="row mt-4">

        <?php
        $where = "WHERE 1=1";

        // SEARCH
        if (!empty($_GET['search'])) {
            $s = $_GET['search'];
            $where .= " AND p.product_name LIKE '%$s%'";
        }

        // CATEGORY (FK FIX)
        if (!empty($_GET['category'])) {
            $cat_id = $_GET['category'];
            $where .= " AND p.category_id = '$cat_id'";
        }

        // CONDITION
        if (!empty($_GET['condition'])) {
            $cond = $_GET['condition'];
            $where .= " AND p.product_condition = '$cond'";
        }

        // SORT
        $order = "ORDER BY p.created_at DESC";

        if (!empty($_GET['sort'])) {

            switch($_GET['sort']) {
                case "az":
                    $order = "ORDER BY p.product_name ASC";
                    break;
                case "za":
                    $order = "ORDER BY p.product_name DESC";
                    break;
                case "low":
                    $order = "ORDER BY p.price ASC";
                    break;
                case "high":
                    $order = "ORDER BY p.price DESC";
                    break;
            }
        }

        // JOIN categories so we can still display name if needed later
        $sql = "
            SELECT p.*, c.category_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.category_id
            $where
            $order
        ";

        $result = mysqli_query($conn, $sql);
        ?>

        <?php if(mysqli_num_rows($result) > 0): ?>

            <?php while($row = mysqli_fetch_assoc($result)): ?>

                <div class="col-md-3 mb-4">

                    <div class="card p-2">

                        <img src="/protea_archive/uploads/<?php echo $row['product_image']; ?>" class="product-img">

                        <p><?php echo $row['product_name']; ?></p>

                        <p>R <?php echo $row['price']; ?></p>

                        <!-- CONDITION & SIZE-->
                        <text class="text-muted">
                            <?php echo $row['size']; ?> | <?php echo $row['product_condition']; ?> 
                        </text>

                        <a href="product_details.php?id=<?php echo $row['product_id']; ?>" class="btn btn-dark btn-sm">
                            View
                        </a>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="col-12 text-center mt-5">
                <h5 class="text-muted">No results found</h5>
            </div>

        <?php endif; ?>

    </div>

</div>

<?php include '../website/includes/footer.php'; ?>