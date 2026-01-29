<?php
require_once 'db.php';

if (!$conn) {
    die("Kết nối CSDL thất bại");
}

$action = $_POST['action'] ?? '';

/* ========= FETCH ========= */
if ($action === 'fetch') {
    header('Content-Type: application/json; charset=utf-8');

    $sql = "
        SELECT 
            gd.id,
            gd.ten_giao_dich,
            gd.ma_giao_dich,
            gd.danh_muc_id,
            dm.ten_danh_muc,
            gd.loai,
            gd.so_tien,
            gd.ngay_giao_dich,
            gd.ghi_chu
        FROM giao_dich gd
        LEFT JOIN danh_muc dm ON gd.danh_muc_id = dm.id
        ORDER BY gd.id DESC
    ";

    $rs = $conn->query($sql);
    $data = [];

    while ($row = $rs->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/* ========= INSERT ========= */
if ($action === 'insert') {
    $ten       = trim($_POST['ten'] ?? '');
    $ma        = trim($_POST['ma'] ?? '');
    $danh_muc  = intval($_POST['danh_muc_id'] ?? 0);
    $loai      = $_POST['loai'] ?? 'chi';
    $so_tien   = floatval($_POST['so_tien'] ?? 0);
    $ngay      = $_POST['ngay_giao_dich'] ?? date('Y-m-d');
    $ghi_chu   = trim($_POST['ghi_chu'] ?? '');

    if ($ten === '' || $so_tien <= 0) {
        echo 0;
        exit;
    }

    $stmt = $conn->prepare("
        INSERT INTO giao_dich
        (ten_giao_dich, ma_giao_dich, danh_muc_id, loai, so_tien, ngay_giao_dich, ghi_chu)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "ssisdss",
        $ten,
        $ma,
        $danh_muc,
        $loai,
        $so_tien,
        $ngay,
        $ghi_chu
    );

    echo $stmt->execute() ? 1 : 0;
    exit;
}

/* ========= UPDATE ========= */
if ($action === 'update') {
    $id        = intval($_POST['id'] ?? 0);
    $ten       = trim($_POST['ten'] ?? '');
    $ma        = trim($_POST['ma'] ?? '');
    $danh_muc  = intval($_POST['danh_muc_id'] ?? 0);
    $loai      = $_POST['loai'] ?? 'chi';
    $so_tien   = floatval($_POST['so_tien'] ?? 0);
    $ngay      = $_POST['ngay_giao_dich'] ?? date('Y-m-d');
    $ghi_chu   = trim($_POST['ghi_chu'] ?? '');

    if ($id <= 0 || $ten === '' || $so_tien <= 0) {
        echo 0;
        exit;
    }

    $stmt = $conn->prepare("
        UPDATE giao_dich
        SET ten_giao_dich = ?,
            ma_giao_dich = ?,
            danh_muc_id = ?,
            loai = ?,
            so_tien = ?,
            ngay_giao_dich = ?,
            ghi_chu = ?
        WHERE id = ?
    ");

    $stmt->bind_param(
        "ssisdssi",
        $ten,
        $ma,
        $danh_muc,
        $loai,
        $so_tien,
        $ngay,
        $ghi_chu,
        $id
    );

    echo $stmt->execute() ? 1 : 0;
    exit;
}

/* ========= DELETE ========= */
if ($action === 'delete') {
    $id = intval($_POST['id'] ?? 0);

    if ($id <= 0) {
        echo 0;
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM giao_dich WHERE id = ?");
    $stmt->bind_param("i", $id);

    echo $stmt->execute() ? 1 : 0;
    exit;
}
