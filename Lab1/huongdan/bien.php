<?php
// Thông tin sinh viên – Lab 01
$hoTen = "Nguyễn Văn An";
$tuoi = 20;
$diemTB = 8.5;
$dangHoc = true;
$truong = "Đại học Phú Yên";
echo "Họ tên: " . $hoTen . "<br>";
echo "Tuổi: $tuoi <br>"; // nháy kép: nhúng được biến
echo 'Tuổi: $tuoi <br>'; // nháy đơn: in nguyên văn
print "Điểm TB: " . $diemTB . "<br>";
var_dump($dangHoc);
echo "<br>";
echo "Trường: " . $truong;
?>