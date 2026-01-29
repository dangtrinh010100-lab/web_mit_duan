<?php
require 'db.php';

$action = $_POST['action'] ?? '';

/* ===============================
   LOAD NGƯỜI DÙNG
================================ */
if($action == "loadNguoiDung"){
    $sql = "SELECT id, ten_dang_nhap FROM nguoi_dung";
    echo json_encode($conn->query($sql)->fetch_all(MYSQLI_ASSOC));
    exit;
}

/* ===============================
   LẤY GIAO DỊCH
================================ */
if($action == "layGiaoDich"){
    $uid = $_POST['nguoi_dung_id'];
    $tu  = $_POST['tu_ngay'];
    $den = $_POST['den_ngay'];

    $stmt = $conn->prepare("
        SELECT g.id,
               g.ten_giao_dich,
               g.so_tien,
               g.loai,
               g.ngay_giao_dich,
               d.ten_danh_muc
        FROM giao_dich g
        JOIN danh_muc d ON g.danh_muc_id = d.id
        WHERE g.nguoi_dung_id = ?
        AND g.ngay_giao_dich BETWEEN ? AND ?
        ORDER BY g.ngay_giao_dich
    ");
    $stmt->bind_param("iss",$uid,$tu,$den);
    $stmt->execute();

    echo json_encode($stmt->get_result()->fetch_all(MYSQLI_ASSOC));
    exit;
}

/* ===============================
   LƯU BÁO CÁO
================================ */
if($action == "saveBaoCao"){
    $uid   = $_POST['nguoi_dung_id'];
    $ngay  = $_POST['ngay_bao_cao'];
    $tong  = $_POST['tong_tien'];
    $ds    = json_decode($_POST['ds_giao_dich'],true);

    $stmt = $conn->prepare("
        INSERT INTO bao_cao(nguoi_dung_id, ngay_bao_cao, tong_tien)
        VALUES(?,?,?)
    ");
    $stmt->bind_param("isd",$uid,$ngay,$tong);
    $stmt->execute();

    $bao_cao_id = $conn->insert_id;

    $stmtCT = $conn->prepare("
        INSERT INTO chi_tiet_bao_cao(bao_cao_id, giao_dich_id, so_tien)
        VALUES(?,?,?)
    ");

    foreach($ds as $v){
        $stmtCT->bind_param(
            "iid",
            $bao_cao_id,
            $v['id'],
            $v['so_tien']
        );
        $stmtCT->execute();
    }

    echo "OK";
    exit;
}
