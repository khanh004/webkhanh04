<?php
?>

<?php

function laSoNguyenTo($n) {
    if ($n < 2) return false;
    if ($n == 2) return true;
    if ($n % 2 == 0) return false;
    for ($i = 3; $i <= sqrt($n); $i += 2) {
        if ($n % $i == 0) return false;
    }
    return true;
}

$ketqua_tinh = null;
$ketqua_kiemtra = null;
$nguyento = null;
$ten = null;

if (isset($_GET['pheptinh'], $_GET['so1'], $_GET['so2'])) {
    $so1 = (float) $_GET['so1'];
    $so2 = (float) $_GET['so2'];
    $pheptinh = $_GET['pheptinh'];

    switch ($pheptinh) {
        case "Cong":
            $ketqua_tinh = $so1 + $so2; $ten = "Cộng"; break;
        case "Tru":
            $ketqua_tinh = $so1 - $so2; $ten = "Trừ"; break;
        case "Nhan":
            $ketqua_tinh = $so1 * $so2; $ten = "Nhân"; break;
        case "Chia":
            $ketqua_tinh = ($so2 != 0) ? ($so1 / $so2) : "Không chia được";
            $ten = "Chia"; break;
    }
}
if (isset($_GET['sokiemtra'])) {
    $sokiemtra = (int) $_GET['sokiemtra'];
    $ketqua_kiemtra = ($sokiemtra % 2 == 0) ? "Số chẵn" : "Số lẻ";
    $nguyento = laSoNguyenTo($sokiemtra) ? "là số nguyên tố" : "không phải là số nguyên tố";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết quả</title>
</head>
<body>
    <h2>KẾT QUẢ</h2>

    <?php if ($ketqua_tinh !== null): ?>
        <p>Phép tính: <?php echo $ten; ?></p>
        <p>Số 1: <?php echo $so1; ?></p>
        <p>Số 2: <?php echo $so2; ?></p>
        <p>Kết quả: <?php echo $ketqua_tinh; ?></p>
    <?php endif; ?>

    <?php if ($ketqua_kiemtra !== null): ?>
        <p>Số <?php echo $sokiemtra; ?> là <?php echo $ketqua_kiemtra; ?> và <?php echo $nguyento; ?>.</p>
    <?php endif; ?>

    <a href="Bai3.php">Quay lại trang trước</a>
</body>
</html>
