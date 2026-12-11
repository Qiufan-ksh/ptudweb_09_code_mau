<?php 
require_once "db1.php";

$thongbao = "";

if (isset($_POST['them'])) {
    $ten_mon      = trim($_POST['ten_mon']);
    $giang_vien   = trim($_POST['giang_vien']);
    $phong_hoc    = trim($_POST['phong_hoc']);
    $thu          = trim($_POST['thu']);
    $tiet_bat_dau = trim($_POST['tiet_bat_dau']);
    $tiet_ket_thuc = trim($_POST['tiet_ket_thuc']);

    if ($ten_mon == "" || $giang_vien == "" || $phong_hoc == "" || $thu == "" || $tiet_bat_dau == "" || $tiet_ket_thuc == "") {
        $thongbao = "Vui lòng nhập đầy đủ thông tin!";
    } else if (!ctype_digit($tiet_bat_dau) || !ctype_digit($tiet_ket_thuc) || (int)$tiet_bat_dau < 1 || (int)$tiet_ket_thuc < (int)$tiet_bat_dau) {
        $thongbao = "Tiết học không hợp lệ!";
    } else {
        $sql = "INSERT INTO ql_tkb (ten_mon, giang_vien, phong_hoc, thu, tiet_bat_dau, tiet_ket_thuc) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        $bat_dau = (int)$tiet_bat_dau;
        $ket_thuc = (int)$tiet_ket_thuc;
        mysqli_stmt_bind_param($stmt, "ssssii", $ten_mon, $giang_vien, $phong_hoc, $thu, $bat_dau, $ket_thuc);
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            echo "<script>
                alert('Thêm thời khóa biểu thành công!');
                window.location.href = 'index.php';
            </script>";
            exit;
        } else {
            $thongbao = "Thêm thất bại: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Thêm thời khóa biểu</title>
</head>
<body>
    <h2>Thêm thời khóa biểu mới</h2>
    <p style="color: red;"><?php echo htmlspecialchars($thongbao); ?></p>
    <form method="POST" action="">
        <label>Tên môn học: </label><br>
        <input type="text" name="ten_mon"><br><br>
        
        <label>Giảng viên: </label><br>
        <input type="text" name="giang_vien"><br><br>
        
        <label>Phòng học: </label><br>
        <input type="text" name="phong_hoc"><br><br>
        
        <label>Thứ: </label><br>
        <select name="thu">
            <option value="">Chọn thứ</option>
            <option value="Thứ 2">Thứ 2</option>
            <option value="Thứ 3">Thứ 3</option>
            <option value="Thứ 4">Thứ 4</option>
            <option value="Thứ 5">Thứ 5</option>
            <option value="Thứ 6">Thứ 6</option>
            <option value="Thứ 7">Thứ 7</option>
            <option value="Chủ nhật">Chủ nhật</option>
        </select><br><br>

        <label>Tiết bắt đầu: </label><br>
        <input type="number" name="tiet_bat_dau" min="1"><br><br>
        
        <label>Tiết kết thúc: </label><br>
        <input type="number" name="tiet_ket_thuc" min="1"><br><br>
        
        <button type="submit" name="them">Thêm lịch học</button>
        <a href="index.php">Quay lại</a>
    </form>
</body>
</html>
<?php mysqli_close($conn); ?>