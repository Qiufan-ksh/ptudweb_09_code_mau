<?php 
require_once "db1.php";

$sql = "SELECT * FROM ql_tkb ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Lỗi truy vấn: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Danh sách thời khóa biểu</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        h2 { text-align: center; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 12px; text-align: center; }
        th { background-color: #e0e0e0; }
        a { text-decoration: none; padding: 6px 10px; border-radius: 4px; display: inline-block; }
        .sua { background-color: #2196F3; color: white; }
        .xoa { background-color: #f44336; color: white; }
        .them { background-color: #4CAF50; color: white; }
    </style>
</head>
<body>
    <h2>Danh sách thời khóa biểu</h2>
    <a class="them" href="create1.php">Thêm thời khóa biểu</a>
    <table>
        <tr>
            <th>STT</th>
            <th>Tên môn học</th>
            <th>Giảng viên</th>
            <th>Phòng</th>
            <th>Thứ</th>
            <th>Tiết bắt đầu</th>
            <th>Tiết kết thúc</th>
            <th>Chức năng</th>
        </tr>
        <?php
        $stt = 1;
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
            <td><?php echo $stt++; ?></td>
            <td><?php echo htmlspecialchars($row['ten_mon']); ?></td>
            <td><?php echo htmlspecialchars($row['giang_vien']); ?></td>
            <td><?php echo htmlspecialchars($row['phong_hoc']); ?></td>
            <td><?php echo htmlspecialchars($row['thu']); ?></td>
            <td><?php echo htmlspecialchars($row['tiet_bat_dau']); ?></td>
            <td><?php echo htmlspecialchars($row['tiet_ket_thuc']); ?></td>
            <td>
                <a class="sua" href="update.php?id=<?php echo $row['id']; ?>">Sửa</a>
                <a class="xoa" href="delete.php?id=<?php echo $row['id']; ?>&act=delete" onclick="return confirm('Bạn có chắc chắn muốn xóa lịch học này hay không?');">Xóa</a>
            </td>
        </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='8'>Chưa có thời khóa biểu nào!</td></tr>";
        }
        ?>
    </table>
</body>
</html>
<?php mysqli_close($conn); ?>