<?php
$nam = 2026;
$thang = 12;

$laNamNhuan = ($nam % 400 == 0) || ($nam % 4 == 0 && $nam % 100 != 0);

echo "<h2>Kiểm tra năm nhuận và số ngày trong tháng</h2>";
echo "<p>Năm <strong>$nam</strong>: " . ($laNamNhuan ? "<strong>Là năm nhuận</strong>" : "<strong>Không phải năm nhuận</strong>") . "</p>";

if ($thang < 1 || $thang > 12) {
    echo "<p style='color:red'>Tháng không hợp lệ.</p>";
} else {
    switch ($thang) {
        case 1: case 3: case 5: case 7: case 8: case 10: case 12:
            $soNgay = 31;
            break;
        case 4: case 6: case 9: case 11:
            $soNgay = 30;
            break;
        case 2:
            $soNgay = $laNamNhuan ? 29 : 28;
            break;
    }
    echo "<p>Tháng <strong>$thang/$nam</strong> có <strong>$soNgay ngày</strong>.</p>";
}
?>