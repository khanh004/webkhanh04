<?php 
require_once "Bai4_1.php";

$array = [];
$numberIn = null;
$max = $min = $sum = $inArray = null;
$arrayCall = [];

if (isset($_POST['array']) && isset($_POST['number'])) {
    $array = array_map('trim', explode(',', $_POST['array']));
    $array = array_map('floatval', $array);


    $numberIn = (float) $_POST['number'];


    $max = timMax($array);
    $min = timMin($array);
    $sum = tinhTong($array);
    $inArray = soTrongMang($array, $numberIn) ? "Có" : "Không";


    $arrayCall = $array;
    sapXep($arrayCall);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARRAY FUNCTIONS</title>
    <link rel="stylesheet" href="Bai4.css">
</head>
<body>
    <div class="container">
        <h2>ARRAY FUNCTIONS</h2>
        <form method="post">
            <label>Nhập mảng (các số cách nhau bằng dấu phẩy):</label><br>
            <input type="text" name="array" required><br><br>

            <label>Nhập số cần kiểm tra:</label><br>
            <input type="number" name="number" required><br><br>

            <button type="submit">Xử lý</button>
        </form>

        <?php if (!empty($array)): ?>
            <p>Mảng ban đầu: <?php echo implode(", ", $array) ?></p>
            <p>Giá trị lớn nhất trong mảng: <?php echo $max ?></p>
            <p>Giá trị nhỏ nhất trong mảng: <?php echo $min ?></p>
            <p>Tổng các phần tử trong mảng: <?php echo $sum ?></p>
            <p>Mảng sau khi sắp xếp: <?php echo implode(", ", $arrayCall) ?></p>
            <p><?php echo $numberIn ?> <?php echo $inArray ?> trong mảng</p>
        <?php endif; ?>
        <form action="https://laptrinhweb.fwh.is/Trangchu.php" method="get" style="margin-top: 20px;">
            <button type="submit">Trở về trang chủ</button>
        </form>
    </div>
</body>
</html>
