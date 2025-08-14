<?php
echo <<<HTML
<link rel="stylesheet" href="Bai2.css">
<table>
<tr>
  <th>STT</th>
  <th>Tên sách</th>
  <th>Nội dung sách</th>
</tr>
HTML;
for($i = 1 ; $i <= 100 ; $i++){
    echo'<tr>';
    echo "<td>$i</td>";
    echo "<td>Tên Sách $i</td>";
    echo "<td>Nội dung sách $i";
    echo'</tr>';

}
echo"</table>";
?>
<form action="https://laptrinhweb.fwh.is/Trangchu.php" method="get" style="margin-top: 20px;">
    <button type="submit">Trở về trang chủ</button>
</form>