<?php
include "db.php";
checkLogin();

header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=greenleaf_plants.csv");

$output = fopen("php://output", "w");
fputcsv($output, ["No.", "Plant Name", "Botanical Name", "Plant Category", "Selling Price", "Available Quantity", "Sunlight Requirement", "Watering Frequency", "Supplier Email", "Added Date"]);
$result = $conn->query("SELECT * FROM plants ORDER BY id");
$no = 1;
while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $no++, $row["pname"], $row["botanical"], $row["category"],
        $row["price"], $row["quantity"], $row["requirement"],
        $row["frequency"], $row["email"], $row["date"]
    ]);
}
fclose($output);