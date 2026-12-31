<?php
// Thông tin sinh viên – Lab 01
    $hoTen = "Nguyễn Văn An";
    $tuoi = 20;
    $diemTB = 8.5;
    $dangHoc = true;
    $truong = "Đại học Phú Yên";
    echo "Họ tên: " . $hoTen . "<br>";
    echo "Tuổi: $tuoi <br>"; // nháy kép: nhúng được biến
/* Khác dấu "" và '', kép sẽ phân tích (parse) nội dung bên trong chuỗi, nhận diện $tuoi là một biến và thay thế bằng giá trị của biến đó
đơn coi mọi thứ bên trong là văn bản thuần túy (in nguyên văn), không kiểm tra hay thay thế biến nên nó in ra đúng chuỗi ký tự
*/ 
    echo 'Tuổi: $tuoi <br>'; // nháy đơn: in nguyên văn
    print "Điểm TB: " . $diemTB . "<br>";
    var_dump($dangHoc);
    echo "<br>";
    echo "Trường: " . $truong;
?>