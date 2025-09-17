<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8" />
<title>ex5</title>
</head>
<body>
<?php 

function solve_linear($coef_a, $coef_b) {
    if ($coef_a == 0) {
        return $coef_b == 0 ? "Phương trình có vô số nghiệm" : "Phương trình vô nghiệm";
    }
    $solution = round(-$coef_b / $coef_a, 2);
    return "x = " . $solution;
}

function solve_quadratic($coef_a, $coef_b, $coef_c) {
    if ($coef_a == 0) {
        return solve_linear($coef_b, $coef_c);
    }
    
    $discriminant = $coef_b * $coef_b - 4 * $coef_a * $coef_c;
    
    if ($discriminant < 0) {
        return "Phương trình vô nghiệm";
    }
    
    if ($discriminant == 0) {
        $root = round(-$coef_b / (2 * $coef_a), 2);
        return "Phương trình có nghiệm kép: x1 = x2 = " . $root;
    }
    
    $sqrt_disc = sqrt($discriminant);
    $root1 = round((-$coef_b + $sqrt_disc) / (2 * $coef_a), 2);
    $root2 = round((-$coef_b - $sqrt_disc) / (2 * $coef_a), 2);
    return "Phương trình có 2 nghiệm phân biệt: x1 = " . $root1 . ", x2 = " . $root2;
}

$result = "";
$input_a = $input_b = $input_c = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $input_a = $_POST["a"];
    $input_b = $_POST["b"];
    $input_c = $_POST["c"];
    $result = solve_quadratic($input_a, $input_b, $input_c);
}
?> 

<form action="" method="post">
<table width="806" border="1" cellspacing="0" cellpadding="5">
<tr>
    <td colspan="4" bgcolor="#336699"><strong>Giải phương trình bậc 2</strong></td>
</tr>
<tr>
    <td width="83">Phương trình</td>
    <td width="236"><input name="a" type="text" value="<?php echo $input_a; ?>" /> X² +</td>
    <td width="218"><input type="text" name="b" value="<?php echo $input_b; ?>" /> X +</td>
    <td width="241"><input type="text" name="c" value="<?php echo $input_c; ?>" /> = 0</td>
</tr>
<tr>
    <td colspan="4">
        Nghiệm:  
        <input type="text" readonly value="<?php echo $result; ?>" size="80" />
    </td>
</tr>
<tr>
    <td colspan="4" align="center">
        <input type="submit" value="Giải" />
    </td>
</tr>
</table>
</form>
</body>
</html>