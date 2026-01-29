<?php
$conn = new mysqli("localhost", "root", "", "ql_chi_tieu_trinh");

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$conn->set_charset("utf8");

