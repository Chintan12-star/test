<?php
session_start();
$conn = new mysqli("localhost", "root", "");
if ($conn->connect_error) {
    die("Database connection failed.");
}
$conn->query("CREATE DATABASE IF NOT EXISTS greenleaf");
$conn->select_db("greenleaf");

$conn->query("CREATE TABLE IF NOT EXISTS user (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    fname VARCHAR(20) DEFAULT NULL,
    email VARCHAR(30) DEFAULT NULL,
    password VARCHAR(255) DEFAULT NULL,
    phone VARCHAR(10) DEFAULT NULL,
    DOB DATE DEFAULT NULL,
    address VARCHAR(30) DEFAULT NULL,
    city VARCHAR(30) DEFAULT NULL,
    acc_type ENUM('customer','staff') DEFAULT NULL,
    preferred ENUM('Email','phone','SMS') DEFAULT NULL
) ENGINE=InnoDB");

$conn->query("CREATE TABLE IF NOT EXISTS plants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pname VARCHAR(20) DEFAULT NULL,
    botanical VARCHAR(20) DEFAULT NULL,
    category VARCHAR(20) DEFAULT NULL,
    price DOUBLE DEFAULT NULL,
    quantity INT DEFAULT NULL,
    requirement VARCHAR(30) DEFAULT NULL,
    frequency VARCHAR(20) DEFAULT NULL,
    email VARCHAR(30) DEFAULT NULL,
    date DATE DEFAULT NULL
) ENGINE=InnoDB");

function checkLogin() {
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
}