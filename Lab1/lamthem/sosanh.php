<?php
$capGiaTri = [
    ["10", 10, '"10"', '10'],
    [true, 1, 'true', '1'],
    [false, 0, 'false', '0'],
    [null, "", 'null', '""'],
    [0, "0", '0', '"0"'],
    [false, null, 'false', 'null']
];

echo "<h2>So sánh == và === trong PHP</h2>";
echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; text-align: center;'>";
echo "<tr style='background-color: #f2f2f2;'><th>Giá trị A</th><th>Giá trị B</th><th>A == B</th><th>A === B</th></tr>";

foreach ($capGiaTri as $cap) {
    $a = $cap[0];
    $b = $cap[1];
    $soSanhBang = ($a == $b) ? "true" : "false";
    $soSanhTuyetDoi = ($a === $b) ? "true" : "false";

    echo "<tr>";
    echo "<td>{$cap[2]}</td>";
    echo "<td>{$cap[3]}</td>";
    echo "<td>$soSanhBang</td>";
    echo "<td>$soSanhTuyetDoi</td>";
    echo "</tr>";
}
echo "</table>";

echo "<h3>Nhận xét:</h3>";
echo "<p>1. Toán tử <code>==</code> chỉ so sánh giá trị sau khi PHP tự động ép kiểu dữ liệu, nên các cặp khác kiểu nhưng tương đương nhau như <code>\"10\"</code> và <code>10</code> hay <code>true</code> và <code>1</code> đều trả về <code>true</code>.</p>";
echo "<p>2. Toán tử <code>===</code> (so sánh tuyệt đối) kiểm tra cả giá trị lẫn kiểu dữ liệu gốc, nên cả 6 cặp trên đều trả về <code>false</code>.</p>";
echo "<p>3. Trong lập trình thực tế, nên ưu tiên dùng <code>===</code> để tránh các lỗi logic không mong muốn khi kiểm tra <code>0</code>, <code>false</code> hoặc <code>null</code>.</p>";
?>