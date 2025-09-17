<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ex1</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            padding-top: 20px;
        }
        table {
            border-collapse: collapse;
            width: 271px;
        }
        td {
            padding: 5px;
        }
        .header {
            background-color: #336699;
            text-align: center;
            color: white;
            font-weight: bold;
        }
        .submit-btn {
            text-align: center;
        }
    </style>
</head>
<body>
    <?php
        $xuat_ten = '';
        if (isset($_POST["Ten"]) && !empty(trim($_POST["Ten"]))) {
            $ten = htmlspecialchars(trim($_POST["Ten"]), ENT_QUOTES, 'UTF-8');
            $xuat_ten = "Chào bạn " . $ten;
        }
    ?>
    <form action="ex1.php" method="post">
        <table border="1">
            <tr>
                <td colspan="2" class="header">In lời chào</td>
            </tr>
            <tr>
                <td width="91">Họ và tên:</td>
                <td width="164">
                    <input type="text" name="Ten" id="chao1" value="<?php echo isset($ten) ? $ten : ''; ?>" />
                </td>
            </tr>
            <tr>
                <td colspan="2"><?php echo $xuat_ten; ?></td>
            </tr>
            <tr>
                <td colspan="2" class="submit-btn">
                    <input type="submit" name="chao" id="chao" value="Xuất" />
                </td>
            </tr>
        </table>
    </form>
</body>
</html>