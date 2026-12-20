<?php
include "db.php";
checkLogin();
$result = $conn->query("SELECT * FROM plants ORDER BY id DESC");
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GreenLeaf Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .greenleaf-navbar {
            min-height: 64px;
            background: #fff;
            border-bottom: 1px solid #e5e5e5;
        }
        .greenleaf-navbar .navbar-brand {
            color: #111;
            font-size: 26px;
            font-weight: 500;
        }
        .greenleaf-navbar .nav-link {
            color: #111;
            font-size: 20px;
        }
        .navbar-actions .btn {
            min-width: 72px;
            border: 0;
            border-radius: 4px;
        }
        .green-carousel img { height: 300px; object-fit: cover; }
        .plant-table thead th {
            background: linear-gradient(90deg, #198754, #20c997, #198754);
            background-size: 200% 200%;
            color: white;
            animation: headerGradient 4s ease infinite;
        }
        @keyframes headerGradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .plant-table tbody tr {
            transition: transform 0.25s ease, background-color 0.25s ease;
        }
        .plant-table tbody tr:hover {
            background-color: #e9f7ef;
            transform: scale(1.01) translateY(-2px) skewY(-0.2deg);
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-md greenleaf-navbar">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="dash2.php">PNMS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#greenleafNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="greenleafNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="add.php">Add Plant</a></li>
            </ul>
            <div class="navbar-actions d-flex gap-2 ms-auto">
                <a class="btn btn-primary text-white" href="pdf.php">PDF</a>
                <a class="btn btn-success text-white" href="excel.php">EXCEL</a>
                <a class="btn btn-danger text-white" href="logout.php">LOGOUT</a>
            </div>
        </div>
    </div>
</nav>

<div class="toast-container position-fixed top-50 start-50 translate-middle p-3" style="z-index: 1090;">
    <div id="welcomeToast" class="toast show" role="alert">
        <div class="toast-header">
            <strong class="me-auto">GreenLeaf</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body">Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>! Welcome to GreenLeaf.</div>
    </div>
</div>

<main class="container my-4">
    <div id="plantCarousel" class="carousel slide green-carousel mb-4" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#plantCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#plantCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#plantCarousel" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="image/fujiphilm-qM8h9J4Piss-unsplash.jpg" class="d-block w-100" alt="Variegated monstera plants">
                <div class="carousel-caption"><h5>Variegated Monstera</h5></div>
            </div>
            <div class="carousel-item">
                <img src="image/vadim-kaipov-8ZELrodSvTc-unsplash.jpg" class="d-block w-100" alt="Indoor nursery collection">
                <div class="carousel-caption"><h5>Indoor Plant Collection</h5></div>
            </div>
            <div class="carousel-item">
                <img src="image/huy-phan-dM317CbttyY-unsplash.jpg" class="d-block w-100" alt="Tropical indoor plants">
                <div class="carousel-caption"><h5>Tropical Indoor Plants</h5></div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#plantCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#plantCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <h2 class="mb-3">Plant Records</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped plant-table">
            <thead>
                <tr>
                    <th>No.</th><th>Plant Name</th><th>Botanical Name</th><th>Plant Category</th>
                    <th>Selling Price</th><th>Available Quantity</th><th>Sunlight Requirement</th>
                    <th>Watering Frequency</th><th>Supplier Email</th><th>Added Date</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php $no = 1; while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($row["pname"]); ?></td>
                    <td><?php echo htmlspecialchars($row["botanical"]); ?></td>
                    <td><?php echo htmlspecialchars($row["category"]); ?></td>
                    <td><?php echo htmlspecialchars($row["price"]); ?></td>
                    <td><?php echo htmlspecialchars($row["quantity"]); ?></td>
                    <td><?php echo htmlspecialchars($row["requirement"]); ?></td>
                    <td><?php echo htmlspecialchars($row["frequency"]); ?></td>
                    <td><?php echo htmlspecialchars($row["email"]); ?></td>
                    <td><?php echo htmlspecialchars($row["date"]); ?></td>
                    <td class="text-nowrap">
                        <a class="btn btn-sm btn-primary" href="edit.php?id=<?php echo $row["id"]; ?>">Edit</a>
                        <a class="btn btn-sm btn-danger" href="delete.php?id=<?php echo $row["id"]; ?>" onclick="return confirm('Are you sure you want to delete this plant?');">Delete</a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>
setTimeout(function () {
    var toast = document.getElementById("welcomeToast");
    if (toast) bootstrap.Toast.getOrCreateInstance(toast).hide();
}, 4000);
</script>
</body>
</html>
