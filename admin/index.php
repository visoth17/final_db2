<?php
$conn = new mysqli("localhost", "root", "", "product_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT products.*, categories.cat_name 
                        FROM products 
                        INNER JOIN categories ON products.cat_id = categories.cat_id 
                        ORDER BY products.produ_id DESC");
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

        <style>
            .card-img-top {
                height: 200px;
                object-fit: cover;
                width: 100%;
            }
        </style>
    </head>

    <body data-topbar="dark">
    
        <div id="layout-wrapper">

            <?php include 'header.php'; ?>

            <?php include 'sidebar.php'; ?>
            <div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row mb-4">
                <div class="col-12">
                    <h4 class="mb-sm-0">All Product</h4>
                </div>
            </div>
            <div class="card" style="width: 100%;">
  
  <div class="card-body" style="background-color: #353434;">
    <h5 class="card-title text-light">Tranding</h5>
    
  

            <div class="row">
                <?php 
                if($result && $result->num_rows > 0):
                    while($row = $result->fetch_assoc()): 
                ?>
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">
                        
                        <div class="card">
                            
                            <img src="uploads/<?php echo $row['image']; ?>" class="card-img-top" alt="...">

                            <div class="card-body">
                                <h6 class="text-muted font-size-13 mb-1">
                                    <?php echo htmlspecialchars($row['cat_name']); ?>
                                </h6> 
                                
                                <h5 class="card-title text-truncate mb-2">
                                    <?php echo htmlspecialchars($row['produ_name']); ?>
                                </h5>
                                
                                <h5 class="card-title text-danger fw-bold mb-3">
                                    $<?php echo number_format($row['price'], 2); ?>
                                </h5>
                                
                                <a href="#" class="btn btn-primary w-100">buy it now</a>
                            </div>
                        </div>

                    </div>
                <?php 
                    endwhile;
                else:
                ?>
                <?php endif; ?>
            </div>

        </div>
    </div>
    <?php include 'footer.php'; ?>
            </div>
            </div>
            </div>
</div>
        <div class="right-bar">
            <div data-simplebar class="h-100">
                <div class="rightbar-title d-flex align-items-center px-3 py-4">
                    <h5 class="m-0 me-2">Settings</h5>
                    <a href="javascript:void(0);" class="right-bar-toggle ms-auto">
                        <i class="mdi mdi-close noti-icon"></i>
                    </a>
                </div>
                <hr class="mt-0" />
                <h6 class="text-center mb-0">Choose Layouts</h6>
                <div class="p-4">
                    <div class="mb-2">
                        <img src="assets/images/layouts/layout-1.jpg" class="img-fluid img-thumbnail" alt="layout-1">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input theme-choice" type="checkbox" id="light-mode-switch" checked>
                        <label class="form-check-label" for="light-mode-switch">Light Mode</label>
                    </div>
                    <div class="mb-2">
                        <img src="assets/images/layouts/layout-2.jpg" class="img-fluid img-thumbnail" alt="layout-2">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input theme-choice" type="checkbox" id="dark-mode-switch" data-bsStyle="assets/css/bootstrap-dark.min.css" data-appStyle="assets/css/app-dark.min.css">
                        <label class="form-check-label" for="dark-mode-switch">Dark Mode</label>
                    </div>
                    <div class="mb-2">
                        <img src="assets/images/layouts/layout-3.jpg" class="img-fluid img-thumbnail" alt="layout-3">
                    </div>
                    <div class="form-check form-switch mb-5">
                        <input class="form-check-input theme-choice" type="checkbox" id="rtl-mode-switch" data-appStyle="assets/css/app-rtl.min.css">
                        <label class="form-check-label" for="rtl-mode-switch">RTL Mode</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="rightbar-overlay"></div>

        <script src="assets/libs/jquery/jquery.min.js"></script>
        <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="assets/libs/metismenu/metisMenu.min.js"></script>
        <script src="assets/libs/simplebar/simplebar.min.js"></script>
        <script src="assets/libs/node-waves/waves.min.js"></script>
        <script src="assets/libs/apexcharts/apexcharts.min.js"></script>
        <script src="assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js"></script>
        <script src="assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-us-merc-en.js"></script>
        <script src="assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
        <script src="assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
        <script src="assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
        <script src="assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
        <script src="assets/js/pages/dashboard.init.js"></script>
        <script src="assets/js/app.js"></script>

    </body>
</html>