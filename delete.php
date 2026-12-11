<?php
require_once "db1.php";

$id  = isset($_GET['id']) ? $_GET['id'] : "";
$act = isset($_GET['act']) ? $_GET['act'] : "";

if (!ctype_digit((string)$id) || (int)$id <= 0 || $act != "delete") {
    die("ID hoặc hành động không hợp lệ!");
}

$id = (int)$id;

$sql = "DELETE FROM ql_tkb WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $thong_bao = "Xóa thời khóa biểu thành công!";
    } else {
        $thong_bao = "Không tìm thấy thời khóa biểu cần xóa!";
    }
} else {
    $thong_bao = "Lỗi xóa dữ liệu: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

echo "<script>
    alert(" . json_encode($thong_bao) . ");
    window.location.href = 'index.php';
</script>";
exit;
?>