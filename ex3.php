<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ex3</title>
    <style>
        body {
            margin-left: 35%;
        }
        table {
           border: 2px solid black;
           border-collapse: collapse;
           width: 400px;
        }
        td {
            border: 2px solid black;
            padding: 5px;
        }
    </style>
</head>
<body>
<?php 
    $text = '';
    $number = '';
    if (isset($_POST["So"])) {
        $number = $_POST["So"];
        if (is_numeric($number) && strlen($number) == 1 && $number >= 0 && $number <= 9) {
            $num = (int)$number;
            $words = [
                0 => "Không",
                1 => "Một",
                2 => "Hai",
                3 => "Ba",
                4 => "Bốn",
                5 => "Năm",
                6 => "Sáu",
                7 => "Bảy",
                8 => "Tám",
                9 => "Chín"
            ];
            $text = $words[$num];
        } else {
            $text = "Không Hợp Lệ";
        }
    }
?>

    <form action="ex3.php" method="post">
        <table>
            <tr>
                <td colspan="3">Đọc Số</td>
            </tr>
            <tr>
                <td>Nhập Số (0-9)</td>
                <td rowspan="2">
                    <input type="submit" value="Submit">
                </td>
                <td>Bằng Chữ</td>
            </tr>
            <tr>
                <td>
                    <input type="text" name="So" size="10" maxlength="1" value="<?php echo htmlspecialchars($number); ?>">
                </td>
                <td>
                    <label><?php echo $text; ?></label>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>