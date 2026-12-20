<?php
include "db.php";
checkLogin();
if (isset($_GET["id"])) {
    $id = (int)$_GET["id"];
    $sql = $conn->prepare("DELETE FROM plants WHERE id=?");
    $sql->bind_param("i", $id);
    $sql->execute();
}
header("Location: dash2.php");
exit;