<?php
$result = null;
$num1 = $num2 = $operator = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num1 = $_POST['num1'] ?? '';
    $num2 = $_POST['num2'] ?? '';
    $operator = $_POST['operator'] ?? '';

    if (is_numeric($num1) && is_numeric($num2)) {
        $num1 = (float) $num1;
        $num2 = (float) $num2;

        switch ($operator) {
            case '+':
                $result = $num1 + $num2;
                break;
            case '-':
                $result = $num1 - $num2;
                break;
            case '*':
                $result = $num1 * $num2;
                break;
            case '/':
                if ($num2 == 0) {
                    $result = "Error: Tidak bisa membagi dengan nol!";
                } else {
                    $result = $num1 / $num2;
                }
                break;
            default:
                $result = "Operator tidak valid!";
        }
    } else {
        $result = "Input harus berupa angka!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Simple PHP Calculator</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 60px auto; }
        input, select { padding: 8px; margin: 5px 0; width: 100%; box-sizing: border-box; }
        button { padding: 10px; width: 100%; background: #2563eb; color: white; border: none; cursor: pointer; }
        .result { margin-top: 20px; padding: 15px; background: #f1f5f9; border-radius: 6px; }
    </style>
</head>
<body>
    <h2>Simple PHP Calculator</h2>
    <form method="POST">
        <input type="number" name="num1" step="any" placeholder="Angka pertama" value="<?= htmlspecialchars($num1) ?>" required>
        <select name="operator">
            <option value="+" <?= $operator === '+' ? 'selected' : '' ?>>+</option>
            <option value="-" <?= $operator === '-' ? 'selected' : '' ?>>-</option>
            <option value="*" <?= $operator === '*' ? 'selected' : '' ?>>*</option>
            <option value="/" <?= $operator === '/' ? 'selected' : '' ?>>/</option>
        </select>
        <input type="number" name="num2" step="any" placeholder="Angka kedua" value="<?= htmlspecialchars($num2) ?>" required>
        <button type="submit">Hitung</button>
    </form>

    <?php if ($result !== null): ?>
        <div class="result">Hasil: <strong><?= $result ?></strong></div>
    <?php endif; ?>
</body>
</html>
