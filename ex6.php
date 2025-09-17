<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ex6</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
        }
        table {
            margin: auto;
            border: 1px solid black;
            padding: 20px;
            background-color: #f2f2f2;
            text-align: center;
        }
        input[type=submit] {
            background-color: brown;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-left: 40px;
        }
    </style>
</head>
<body>
    <form action="ex6.php" method="post">
        <table>
            <tr>
                <td>
                    <h2>NHẬP VÀ TÍNH TRÊN DÃY SỐ</h2>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <label for="input_array">Nhập dãy số:</label>
                    <input type="text" name="nhapdayso" id="input_array" value="<?php echo isset($_POST['nhapdayso']) ? $_POST['nhapdayso'] : ''; ?>">
                </td>
            </tr>
            <tr>
                <td>
                    <input type="submit" value="Tổng dãy số" name="calc_sum">
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <label for="result">Tổng dãy số:</label>
                    <input type="text" name="ketqua" id="result" value="<?php
                    if (isset($_POST['calc_sum'])) {
                        $numbers = $_POST['nhapdayso'];
                        $sum = 0;
                        $array = explode(',', $numbers);
                        foreach ($array as $value) {
                            $value = trim($value);
                            if (is_numeric($value)) {
                                $sum += (float)$value;
                            }
                        }
                        echo $sum;
                    }
                    ?>">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>