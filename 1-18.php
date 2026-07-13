<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>get,post関数の練習2</title>
</head>
<body>
    <form action="1-18.php" method="post">
        <label>quantity: </label><br>
        <input type="text" name="quantity">
        <input type="submit" value="total">
    </form>
</body>
</html>
<?php
//GET関数はwebへリクエストした際にパラメータがURLに表示されてしまう
//POST関数はwebへリクエストした際にパラメータがURLに表示されない
//webページからユーザー名やパスワードを送信する際はPOSTが望ましい
    $item = 'pizza';
    $price = 5.99;
    $quantity = $_POST['quantity'];
    $total = null;

    $total = $quantity * $price;

    echo "You have ordered {$quantity} x {$item}/s <br>";
    echo "Your total is: \${$total}";
?>