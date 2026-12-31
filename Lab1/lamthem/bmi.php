<?php

$canNang = 65;
$chieuCao = 1.70;

echo "<h2>Tính chỉ số BMI</h2>";

if ($canNang <= 0 || $chieuCao <= 0) {
    echo "<p style='color:red;'>Cân nặng và chiều cao phải lớn hơn 0.</p>";
} else {
    // Tính BMI = cân nặng / (chiều cao)^2
    $bmi = $canNang / ($chieuCao * $chieuCao);
    $bmiLamTron = number_format($bmi, 1);

    // Phân loại
    if ($bmi < 18.5) {
        $phanLoai = "Gầy";
    } elseif ($bmi < 25) {
        $phanLoai = "Bình thường";
    } elseif ($bmi < 30) {
        $phanLoai = "Thừa cân";
    } else {
        $phanLoai = "Béo phì";
    }

    echo "<p>Cân nặng: <strong>$canNang kg</strong></p>";
    echo "<p>Chiều cao: <strong>$chieuCao m</strong></p>";
    echo "<p>Chỉ số BMI: <strong>$bmiLamTron</strong></p>";
    echo "<p>Phân loại: <strong>$phanLoai</strong></p>";
}
?>