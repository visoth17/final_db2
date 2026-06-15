<?php
$conn = new mysqli("localhost", "root", "", "product_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("CREATE TABLE IF NOT EXISTS products (
    produ_id INT AUTO_INCREMENT PRIMARY KEY,
    cat_id INT NOT NULL,
    produ_name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    image VARCHAR(255) NULL
)");

if (isset($_POST['save_product'])) {
    $produ_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $cat_id = mysqli_real_escape_string($conn, $_POST['cat_id']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $id = $_POST['id'];
    
    $old_image = isset($_POST['old_image']) ? $_POST['old_image'] : '';
    $image_name = $old_image; 

    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        $target_dir = "uploads/";
        
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_extension = pathinfo($_FILES["product_image"]["name"], PATHINFO_EXTENSION);
        $image_name = "img_" . time() . "." . $file_extension;
        $target_file = $target_dir . $image_name;
       if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
            if ($id != "" && !empty($old_image) && file_exists($target_dir . $old_image)) {
                unlink($target_dir . $old_image);
            }
        } else {
            $image_name = $old_image; 
        }
    }
    
    if ($id == "") {
        $conn->query("INSERT INTO products (cat_id, produ_name, price, image) VALUES ('$cat_id', '$produ_name', '$price', '$image_name')");
    } else {
        $id = intval($id);
        $conn->query("UPDATE products SET cat_id='$cat_id', produ_name='$produ_name', price='$price', image='$image_name' WHERE produ_id=$id");
    }
    
    header("Location: product.php");
    exit();
}


if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    if ($id > 0) {
        
        $res_img = $conn->query("SELECT image FROM products WHERE produ_id = $id");
        if ($row_img = $res_img->fetch_assoc()) {
            if (!empty($row_img['image']) && file_exists("uploads/" . $row_img['image'])) {
                unlink("uploads/" . $row_img['image']);
            }
        }

        $delete_query = "DELETE FROM products WHERE produ_id = $id";
        if ($conn->query($delete_query)) {
            header("Location: product.php?status=success");
            exit();
        } 
    }
}


$edit_id = ""; $edit_name = ""; $edit_cat_id = ""; $edit_price = ""; $edit_image = "";
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM products WHERE produ_id=$id");
    if ($row = $res->fetch_assoc()) {
        $edit_id = $row['produ_id'];
        $edit_name = $row['produ_name'];
        $edit_cat_id = $row['cat_id']; 
        $edit_price = $row['price']; 
        $edit_image = $row['image']; 
    }
}

$result = $conn->query("SELECT products.*, categories.cat_name 
                        FROM products 
                        INNER JOIN categories ON products.cat_id = categories.cat_id 
                        ORDER BY products.produ_id DESC");

$categories_list = $conn->query("SELECT * FROM categories ORDER BY cat_name ASC");
?>

<!doctype html>
<html lang="en">

    <head>
        <meta charset="utf-8" />
        <title>UC PHP</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" href="assets/images/favicon.ico">
        <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
    </head>

    <body data-topbar="dark">
        <div id="layout-wrapper">

            <?php include 'header.php'; ?>
            <?php include 'sidebar.php'; ?>
            
            <div class="main-content">
                <div class="page-content">
                    <div class="container-fluid">
                        
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0">Product List</h4>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xl-8">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4">Latest Products</h4>
    
                                        <div class="table-responsive">
                                            <table class="table table-centered mb-0 align-middle table-hover table-nowrap">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width: 60px;">ID</th>
                                                        <th>Image</th>
                                                        <th>Product Name</th>
                                                        <th>Category</th>
                                                        <th>Price</th>
                                                        <th style="width: 150px;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    $count = 1;
                                                    if($result && $result->num_rows > 0):
                                                        while($row = $result->fetch_assoc()): 
                                                    ?>
                                                    <tr>
                                                        <td><h6 class="mb-0"><?php echo $count++; ?></h6></td>
                                                        <td>
                                                            <?php if(!empty($row['image']) && file_exists("uploads/".$row['image'])): ?>
                                                                <img src="uploads/<?php echo $row['image']; ?>" alt="img" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                                            <?php else: ?>
                                                                <img src="assets/images/users/avatar-1.jpg" alt="no-img" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?php echo htmlspecialchars($row['produ_name']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['cat_name']); ?></td>
                                                        <td><strong>$<?php echo number_format($row['price'], 2); ?></strong></td>
                                                        <td>
                                                            <a href="product.php?edit=<?php echo $row['produ_id']; ?>" class="btn btn-sm btn-info text-white">edit</a>
                                                            <a href="product.php?delete=<?php echo $row['produ_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('bro jng delete men')">delete</a>
                                                        </td>
                                                    </tr>
                                                    <?php 
                                                        endwhile;
                                                    endif; 
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4"><?php echo ($edit_id != "") ? "Edit Product" : "Form Insert Product"; ?></h4>
                                         
                                         <form action="product.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                                            
                                            <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
                                            <input type="hidden" name="old_image" value="<?php echo $edit_image; ?>">

                                            <div class="row">
                                               <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="cat_id" class="form-label">Choose Category</label>
                                                        <select name="cat_id" id="cat_id" class="form-select" required>
                                                            <option value=""> Select Category </option>
                                                            <?php 
                                                            if($categories_list && $categories_list->num_rows > 0):
                                                                while($cat = $categories_list->fetch_assoc()):
                                                            ?>
                                                                <option value="<?php echo $cat['cat_id']; ?>" <?php echo ($edit_cat_id == $cat['cat_id']) ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($cat['cat_name']); ?>
                                                                </option>
                                                            <?php 
                                                                endwhile;
                                                            endif; 
                                                            ?>
                                                        </select>
                                                        <div class="invalid-feedback">Please select a main category.</div>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label for="product_name" class="form-label">Product Name</label>
                                                        <input type="text" name="product_name" class="form-control" id="product_name"
                                                            placeholder="Enter product name" value="<?php echo htmlspecialchars($edit_name); ?>" required>
                                                        <div class="invalid-feedback">Please insert product name.</div>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label for="price" class="form-label">Product Price</label>
                                                        <input type="number" step="0.01" name="price" class="form-control" id="price"
                                                            placeholder="0.00" value="<?php echo htmlspecialchars($edit_price); ?>" required>
                                                        <div class="invalid-feedback">Please insert product price.</div>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label for="product_image" class="form-label">Product Image</label>
                                                        <input type="file" name="product_image" class="form-control" id="product_image" accept="image/*" <?php echo ($edit_id == "") ? "required" : ""; ?>>
                                                        <div class="invalid-feedback">Please select an image file.</div>
                                                    </div>
                                                </div>
                                            </div>
                                           
                                            <div>
                                                <button class="btn btn-primary" type="submit" name="save_product">Submit form</button>
                                                <?php if($edit_id != ""): ?>
                                                    <a href="product.php" class="btn btn-secondary">Cancel</a>
                                                <?php endif; ?>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
               
                <?php include 'footer.php'; ?>
            </div>
        </div>

        <div class="rightbar-overlay"></div>

        <script src="assets/libs/jquery/jquery.min.js"></script>
        <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="assets/libs/metismenu/metisMenu.min.js"></script>
        <script src="assets/libs/simplebar/simplebar.min.js"></script>
        <script src="assets/libs/node-waves/waves.min.js"></script>
        <script src="assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
        <script src="assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
        <script src="assets/libs/parsleyjs/parsley.min.js"></script>
        <script src="assets/js/pages/form-validation.init.js"></script>
        <script src="assets/js/app.js"></script>
    </body>
</html>