<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>ex4</title>
</head>
<body>
<?php
$sum = $product = $even_sum = $odd_sum = '';
$start = $end = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $start = (int)$_POST["so_dau"];
    $end = (int)$_POST["so_cuoi"];

    // Hoán đổi nếu số đầu lớn hơn số cuối
    if ($start > $end) {
        list($start, $end) = [$end, $start];
    }

    $sum = 0;
    $product = 1;
    $even_sum = 0;
    $odd_sum = 0;

    while ($start <= $end) {
        $sum += $start;
        $product *= $start;
        $even_sum += ($start % 2 == 0) ? $start : 0;
        $odd_sum += ($start % 2 != 0) ? $start : 0;
        $start++;
    }
}
?>

<form action="" method="post">
  <table width="728" border="1" cellspacing="0" cellpadding="5">
    <tr>
      <td width="122">&nbsp;</td>
      <td width="76">Số bắt đầu</td>
      <td width="169">
        <input type="text" name="so_dau" value="<?php echo $start; ?>" />
      </td>
      <td width="152">Số kết thúc</td>
      <td width="175">
        <input type="text" name="so_cuoi" value="<?php echo $end; ?>" />
      </td>
    </tr>
    <tr>
      <td colspan="5"><strong>Kết quả</strong></td>
    </tr>
    <tr>
      <td>Tổng các số</td>
      <td colspan="4">
        <input type="text" readonly value="<?php echo $sum; ?>" />
      </td>
    </tr>
    <tr>
      <td>Tích các số</td>
      <td colspan="4">
        <input type="text" readonly value="<?php echo $product; ?>" />
      </td>
    </tr>
    <tr>
      <td>Tổng các số chẵn</td>
      <td colspan="4">
        <input type="text" readonly value="<?php echo $even_sum; ?>" />
      </td>
    </tr>
    <tr>
      <td>Tổng các số lẻ</td>
      <td colspan="4">
        <input type="text" readonly value="<?php echo $odd_sum; ?>" />
      </td>
    </tr>
    <tr>
      <td colspan="5" align="center">
        <input type="submit" value="Tính toán" />
      </td>
    </tr>
  </table>
</form>
</body>
</html>