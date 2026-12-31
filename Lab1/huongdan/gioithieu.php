<?php
$hoTen = "Trần Minh Hòa";
$mssv = "241CTT043";
 $lop = "DHC24CTT01";
$email = "241ctt043_hoa@pyu.edu.vn";
$soThich = ["Đi tour", "Đọc sách", "Nghe nhạc"];

echo "<h1>Giới thiệu bản thân</h1>";
echo "<p><strong>Họ và tên:</strong> $hoTen</p>";
echo "<p><strong>MSSV:</strong> $mssv</p>";
echo "<p><strong>Lớp:</strong> $lop</p>";
echo "<p><strong>Email:</strong> $email</p>";

echo "<h3>Sở thích:</h3>";
echo "<ul>";
foreach ($soThich as $item) {
    echo "<li>$item</li>";
}
echo "</ul>";
?>