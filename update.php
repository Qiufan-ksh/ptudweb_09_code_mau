<?php
// Phần 1: Kết nối CSDL
require_once "db1.php";

// Phần 2: Lấy id từ URL
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("ID không hợp lệ!");
}
$id = (int)$_GET['id'];
$thongbao = "";

// Phần 3: Lấy dữ liệu cũ từ database
$sql = "SELECT * FROM ql_tkb WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$row) {
    die("Không tìm thấy thời khóa biểu!");
}

// Phần 4: Xử lý cập nhật khi bấm nút Update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $ten_mon       = trim($_POST['ten_mon']);
    $giang_vien    = trim($_POST['giang_vien']);
    $phong_hoc     = trim($_POST['phong_hoc']);
    $thu           = trim($_POST['thu']);
    $tiet_bat_dau  = trim($_POST['tiet_bat_dau']);
    $tiet_ket_thuc = trim($_POST['tiet_ket_thuc']);

    if ($ten_mon == "" || $giang_vien == "" || $phong_hoc == "" || $thu == "" || $tiet_bat_dau == "" || $tiet_ket_thuc == "") {
        $thongbao = "Vui lòng nhập đầy đủ thông tin!";
    } else if (!ctype_digit($tiet_bat_dau) || !ctype_digit($tiet_ket_thuc) || (int)$tiet_bat_dau < 1 || (int)$tiet_ket_thuc < (int)$tiet_bat_dau) {
        $thongbao = "Tiết học không hợp lệ!";
    } else {
        $sql_update = "UPDATE ql_tkb 
                       SET ten_mon = ?, 
                           giang_vien = ?,
                           phong_hoc = ?,
                           thu = ?,
                           tiet_bat_dau = ?,
                           tiet_ket_thuc = ?
                       WHERE id = ?";
        $stmt_update = mysqli_prepare($conn, $sql_update);
        $bat_dau = (int)$tiet_bat_dau;
        $ket_thuc = (int)$tiet_ket_thuc;
        mysqli_stmt_bind_param($stmt_update, "ssssiii", $ten_mon, $giang_vien, $phong_hoc, $thu, $bat_dau, $ket_thuc, $id);
        
        if (mysqli_stmt_execute($stmt_update)) {
            mysqli_stmt_close($stmt_update);
            mysqli_close($conn);
            echo "<script>
                alert('Cập nhật thời khóa biểu thành công!');
                window.location.href = 'index.php';
            </script>";
            exit;
        } else {
            $thongbao = "Cập nhật thất bại: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt_update);
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Cập nhật thời khóa biểu</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        h2 { text-align: center; }
        form { width: 400px; margin: auto; }
        input, select { width: 100%; padding: 10px; margin: 8px 0 15px; box-sizing: border-box; }
        button { padding: 10px 20px; background-color: #2196F3; color: white; border: none; cursor: pointer; }
        .thongbao { color: red; text-align: center; }
    </style>
</head>
<body>
    <h2>Cập nhật thời khóa biểu</h2>
    <p class="thongbao">
        <?php echo htmlspecialchars($thongbao); ?>
    </p>
    <form method="POST"
          action="update.php?id=<?php echo $id; ?>" 
          onsubmit="return confirm('Bạn có chắc chắn muốn cập nhật không?');">
        
        Tên môn học: 
        <input type="text" name="ten_mon" value="<?php echo htmlspecialchars($row['ten_mon']); ?>" required>
        
        Giảng viên: 
        <input type="text" name="giang_vien" value="<?php echo htmlspecialchars($row['giang_vien']); ?>" required>
        
        Phòng học: 
        <input type="text" name="phong_hoc" value="<?php echo htmlspecialchars($row['phong_hoc']); ?>" required>
        
        Thứ:
        <select name="thu" required>
            <?php 
            $ds_thu = array("Thứ 2", "Thứ 3", "Thứ 4", "Thứ 5", "Thứ 6", "Thứ 7", "Chủ nhật");
            foreach ($ds_thu as $ngay) {
                $selected = ($row['thu'] == $ngay) ? "selected" : "";
                echo "<option value='" . htmlspecialchars($ngay) . "' $selected>" . htmlspecialchars($ngay) . "</option>";
            }
            ?>
        </select>
        
        Tiết bắt đầu:
        <input type="number" name="tiet_bat_dau" min="1" value="<?php echo htmlspecialchars((string)$row['tiet_bat_dau']); ?>" required>

        Tiết kết thúc:
        <input type="number" name="tiet_ket_thuc" min="1" value="<?php echo htmlspecialchars((string)$row['tiet_ket_thuc']); ?>" required>

        <button type="submit" name="update" value="1">Update</button>
        <a href="index.php">Quay lại</a>
    </form>
</body>
</html>
<?php mysqli_close($conn); ?>