<?php
require_once 'db.php';

if (!$conn) {
    die("Lỗi kết nối CSDL");
}

$action = $_POST['action'] ?? '';

/* ================= FETCH ================= */
if ($action === 'fetch') {
    $sql = "SELECT id, ten_danh_muc, mo_ta 
            FROM danh_muc 
            ORDER BY id DESC";
    $rs = $conn->query($sql);

    $data = [];
    while ($row = $rs->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/* ================= INSERT ================= */
if ($action === 'insert') {
    $ten = trim($_POST['ten_danh_muc'] ?? '');
    $mo_ta = trim($_POST['mo_ta'] ?? '');

    if ($ten === '') {
        echo 0;
        exit;
    }

    $stmt = $conn->prepare(
        "INSERT INTO danh_muc (ten_danh_muc, mo_ta) 
         VALUES (?, ?)"
    );
    $stmt->bind_param("ss", $ten, $mo_ta);

    echo $stmt->execute() ? 1 : 0;
    exit;
}

/* ================= UPDATE ================= */
if ($action === 'update') {
    $id = intval($_POST['id'] ?? 0);
    $ten = trim($_POST['ten_danh_muc'] ?? '');
    $mo_ta = trim($_POST['mo_ta'] ?? '');

    if ($id <= 0 || $ten === '') {
        echo 0;
        exit;
    }

    $stmt = $conn->prepare(
        "UPDATE danh_muc 
         SET ten_danh_muc = ?, mo_ta = ? 
         WHERE id = ?"
    );
    $stmt->bind_param("ssi", $ten, $mo_ta, $id);

    echo $stmt->execute() ? 1 : 0;
    exit;
}

/* ================= DELETE ================= */
if ($action === 'delete') {
    $id = intval($_POST['id'] ?? 0);

    if ($id <= 0) {
        echo 0;
        exit;
    }

    $stmt = $conn->prepare(
        "DELETE FROM danh_muc WHERE id = ?"
    );
    $stmt->bind_param("i", $id);

    echo $stmt->execute() ? 1 : 0;
    exit;
}
