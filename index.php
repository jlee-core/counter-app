<?php
session_start();
echo session_save_path();


$currentAmount = $_SESSION['currentAmount'] ?? 0;
$history = $_SESSION['history'] ?? [];
$changeAmount = $_POST['changeAmount'] ?? null;

//増加
if (isset($_POST['plus']) && is_numeric($changeAmount)) {
    $currentAmount += $changeAmount;
    $history[] = $changeAmount;
}

//減少
if (isset($_POST['minus']) && is_numeric($changeAmount)) {
    $currentAmount -= $changeAmount;
    $history[] = -$changeAmount;
}

//リセット
if (isset($_POST['reset'])) {
    $currentAmount = 0;
    $history = [];
}

// Cookie
if ($changeAmount !== null) {
    setcookie('lastValue', $changeAmount, time() + 3600);
}

//Session保存
$_SESSION['currentAmount'] = $currentAmount;
$_SESSION['history'] = $history;
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>カウンターアプリ</title>
</head>

<body>
    <form action="index.php" method="POST">

        <p>
            値を入力：
            <input type="text" name="changeAmount">
        </p>

        <p>
            <button type="submit" name="plus" value="plus">+</button>
            <button type="submit" name="minus" value="minus">-</button>
            <button type="submit" name="reset" value="reset">リセット</button>
        </p>

        <p>
            結果： <?php echo $currentAmount ?>
        </p>

        <h2>履歴</h2>
        <?php 
        foreach ($history as $value) {
            echo '<p>' . $value . '</p>';
        } 
        ?>
    </form>
</body>

</html>