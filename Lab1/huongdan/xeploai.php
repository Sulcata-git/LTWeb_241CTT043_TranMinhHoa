<?php
$diemTB = 5.0;

echo "<h2>Xếp loại học lực</h2>";
echo "<p>Điểm trung bình: <strong>$diemTB</strong></p>";

if ($diemTB < 0 || $diemTB > 10) {
    echo "<p style='color:red'><strong>Điểm không hợp lệ</strong></p>";
} elseif ($diemTB >= 9.0) {
    echo "<p>Xếp loại: <strong>Xuất sắc</strong></p>";
} elseif ($diemTB >= 8.0) {
    echo "<p>Xếp loại: <strong>Giỏi</strong></p>";
} elseif ($diemTB >= 6.5) {
    echo "<p>Xếp loại: <strong>Khá</strong></p>";
} elseif ($diemTB >= 5.0) {
    echo "<p>Xếp loại: <strong>Trung bình</strong></p>";
} else {
    echo "<p>Xếp loại: <strong>Chưa đạt</strong></p>";
}
?>