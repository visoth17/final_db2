<?php

$conn = new mysqli("localhost", "root", "", "product_db");


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("CREATE TABLE IF NOT EXISTS categories (
    cat_id INT AUTO_INCREMENT PRIMARY KEY,
    cat_name VARCHAR(255) NOT NULL
)");


if (isset($_POST['save_category'])) {
    $cat_name = mysqli_real_escape_string($conn, $_POST['category_name']);
    $id = $_POST['id'];
    
    if ($id == "") {
      
        $conn->query("INSERT INTO categories (cat_name) VALUES ('$cat_name')");
    } else {
      
        $conn->query("UPDATE categories SET cat_name='$cat_name' WHERE cat_id=$id");
    }
    
    header("Location: category.php");
    exit();
}


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM categories WHERE cat_id=$id");
   
    header("Location: category.php");
    exit();
}


$edit_id = ""; $edit_name = "";
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $res = $conn->query("SELECT * FROM categories WHERE cat_id=$id");
    if ($row = $res->fetch_assoc()) {
        $edit_id = $row['cat_id'];
        $edit_name = $row['cat_name'];
    }
}


$result = $conn->query("SELECT * FROM categories ORDER BY cat_id DESC");
?>

<!doctype html>
<html lang="en">

    <head>
        <meta charset="utf-8" />
        <title>UC PHP</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
        <meta content="Themesdesign" name="author" />
        <link rel="shortcut icon" href="assets/images/favicon.ico">
        <link href="assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.css" rel="stylesheet" type="text/css" />
        <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />  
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
                                    <h4 class="mb-sm-0">Category List</h4>
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Upcube</a></li>
                                            <li class="breadcrumb-item active">Dashboard</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-8">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4">Latest Categories</h4>
    
                                        <div class="table-responsive">
                                            <table class="table table-centered mb-0 align-middle table-hover table-nowrap">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width: 80px;">ID</th>
                                                        <th>Category Name</th>
                                                        <th style="width: 150px;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    $count = 1;
                                                    if($result->num_rows > 0):
                                                        while($row = $result->fetch_assoc()): 
                                                    ?>
                                                    <tr>
                                                        <td><h6 class="mb-0"><?php echo $count++; ?></h6></td>
                                                        <td><?php echo htmlspecialchars($row['cat_name']); ?></td>
                                                        <td>
                                                            <a href="category.php?edit=<?php echo $row['cat_id']; ?>" class="btn btn-sm btn-info text-white">edit</a>
                                                            <a href="category.php?delete=<?php echo $row['cat_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('bro jng delete men')">delete</a>
                                                        </td>
                                                    </tr>
                                                    <?php 
                                                        endwhile;
                                                    else:
                                                    ?>
                                                    
                                                    <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4"><?php echo ($edit_id != "") ? "Category" : "Form Insert Category"; ?></h4>
                                         
                                         <form action="category.php" method="POST" class="needs-validation" novalidate>
                                            
                                            <input type="hidden" name="id" value="<?php echo $edit_id; ?>">

                                            <div class="row">
                                               <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="validationCustom04" class="form-label">Category Name</label>
                                                        <input type="text" name="category_name" class="form-control" id="validationCustom04"
                                                            placeholder="Enter category name" value="<?php echo htmlspecialchars($edit_name); ?>" required>
                                                        <div class="invalid-feedback">
                                                            Please insert category name.
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                           
                                            <div>
                                                <button class="btn btn-primary" type="submit" name="save_category">Submit form</button>
                                                <?php if($edit_id != ""): ?>
                                                    <a href="category.php" class="btn btn-secondary">Cancel</a>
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