<?php
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang Nhập liệu</title>
</head>
<body>
    <h2>PHÉP TÍNH TRÊN HAI SỐ</h2>

    <form action="Bai3_2.php" method="get">
        <p>Chọn phép tính: 
            <input type="radio" name="pheptinh" value="Cong" required> Cộng
            <input type="radio" name="pheptinh" value="Tru"> Trừ
            <input type="radio" name="pheptinh" value="Nhan"> Nhân
            <input type="radio" name="pheptinh" value="Chia"> Chia
        </p>
        <p>Số thứ nhất: <input type="number" name="so1" required></p>
        <p>Số thứ hai: <input type="number" name="so2" required></p>
        <input type="submit" value="Tính">
    </form>

    <hr>

    <form action="Bai3_2.php" method="get">
        <p>Số kiểm tra: <input type="number" name="sokiemtra" required></p>
        <input type="submit" value="Kiểm tra">
    </form>
    <form action="https://laptrinhweb.fwh.is/Trangchu.php" method="get" style="margin-top: 20px;">
            <button type="submit">Trở về trang chủ</button>
        </form>
</body>
</html>
