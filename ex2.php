<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ex2</title>
</head>
<body>
    <?php
    $result = '';
    if (isset($_POST["a"]) && isset($_POST["b"])) {
        $coef_a = $_POST["a"];
        $coef_b = $_POST["b"];
        if ($coef_a == 0) {
            $result = $coef_b == 0 ? "Phương trình có vô số nghiệm" : "Phương trình vô nghiệm";
        } else {
            $solution = round(-$coef_b / $coef_a, 2);
            $result = "x = $solution";
        }
    }
    ?>
    <form action="ex2.php" method="post">
        <table width="650" border="1" align="center" cellpadding="8">
            <tr>
                <td colspan="3" bgcolor="#336699" align="center" style="color:white; font-weight:bold;">
                    Giải phương trình bậc 1
                </td>
            </tr>
            <tr>
                <td width="120">Phương trình</td>
                <td width="250">
                    <input type="text" name="a" value="<?php echo isset($coef_a) ? $coef_a : ''; ?>" /> X +
                </td>
                <td width="352">
                    <input type="text" name="b" value="<?php echo isset($coef_b) ? $coef_b : ''; ?>" /> = 0
                </td>
            </tr>
            <tr>
                <td colspan="3">
                    Nghiệm:
                    <input type="text" name="kq" value="<?php echo isset($result) ? $result : ''; ?>" readonly/>
                </td>
            </tr>
            <tr>
                <td colspan="3" align="center">
                    <input type="submit" name="chao" value="Xuất" />
                </td>
            </tr>
        </table>
    </form>
</body>
</html>