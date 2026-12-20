<?php
include "db.php";
checkLogin();

$id = (int)$_GET["id"];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = $conn->prepare("UPDATE plants SET pname=?,botanical=?,category=?,price=?,quantity=?,requirement=?,frequency=?,email=?,date=? WHERE id=?");
    $sql->bind_param("sssdissssi",
        $_POST["pname"], $_POST["bname"], $_POST["category"], $_POST["price"],
        $_POST["quantity"], $_POST["requirement"], $_POST["frequency"],
        $_POST["email"], $_POST["date"], $id);
    $sql->execute();
    header("Location: dash2.php");
    exit;
}
$sql = $conn->prepare("SELECT * FROM plants WHERE id=?");
$sql->bind_param("i", $id);
$sql->execute();
$plant = $sql->get_result()->fetch_assoc();
if (!$plant) {
    header("Location: dash2.php");
    exit;
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
        <style>
            .greenleaf-navbar { min-height:64px; background:#fff; border-bottom:1px solid #e5e5e5; }
            .greenleaf-navbar .navbar-brand { color:#111; font-size:26px; font-weight:500; }
            .greenleaf-navbar .nav-link { color:#111; font-size:20px; }
            .navbar-actions .btn { min-width:72px; border:0; border-radius:4px; }
        </style>
    </head>

    <body>
        <header>
            <nav class="navbar navbar-expand-md greenleaf-navbar">
                <div class="container-fluid px-4">
                    <a class="navbar-brand" href="dash2.php">PNMS</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#greenleafNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="greenleafNav">
                        <ul class="navbar-nav me-auto"><li class="nav-item"><a class="nav-link" href="add.php">Add Plant</a></li></ul>
                        <div class="navbar-actions d-flex gap-2 ms-auto">
                            <a class="btn btn-primary text-white" href="pdf.php">PDF</a>
                            <a class="btn btn-success text-white" href="excel.php">EXCEL</a>
                            <a class="btn btn-danger text-white" href="logout.php">LOGOUT</a>
                        </div>
                    </div>
                </div>
            </nav>
            <h2 class="text-center mt-4">EDIT PLANT DETAILS</h2>
        </header>
        <main>
           <div
                class="container col-5 rounded shadow p-5"
            >
                <form action="" method="post">
                <div class="mb-3">
                    <label for="" class="form-label">Plant Name </label>
                    <input
                        type="text"
                        class="form-control"
                        name="pname"
                        value="<?php echo htmlspecialchars($plant['pname']); ?>"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Botanical Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="bname"
                        value="<?php echo htmlspecialchars($plant['botanical']); ?>"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Plant Category</label>
                    <input
                        type="text"
                        class="form-control"
                        name="category"
                        value="<?php echo htmlspecialchars($plant['category']); ?>"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Selling Price</label>
                    <input
                        type="number"
                        class="form-control"
                        name="price"
                        value="<?php echo htmlspecialchars($plant['price']); ?>"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Available Quantity</label>
                    <input
                        type="number"
                        class="form-control"
                        name="quantity"
                        value="<?php echo htmlspecialchars($plant['quantity']); ?>"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Sunlight Requirement</label>
                    <input
                        type="text"
                        class="form-control"
                        name="requirement"
                        value="<?php echo htmlspecialchars($plant['requirement']); ?>"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Watering Frequency </label>
                    <input
                        type="text"
                        class="form-control"
                        name="frequency"
                        value="<?php echo htmlspecialchars($plant['frequency']); ?>"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Supplier Email</label>
                    <input
                        type="email"
                        class="form-control"
                        name="email"
                        value="<?php echo htmlspecialchars($plant['email']); ?>"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Added Date</label>
                    <input
                        type="date"
                        class="form-control"
                        name="date"
                        value="<?php echo htmlspecialchars($plant['date']); ?>"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    UPDATE
                </button>
                
                
                </form>
            </div>
            
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
