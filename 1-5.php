<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php練習中だぜ</title>
</head>
<body>
    <?php
    $x = TRUE;
    var_dump($x);
    echo '<br/>';
    $x = (string) 10;
    var_dump($x);
    echo '<br/>';
    $x = (int) "10";
    var_dump($x);
    echo '<br/>';
    $x = (bool) 'a';
    var_dump($x);
    echo '<br/>';
    $x = 10 + 10;
    echo $x;
    echo '<br/>';
    $x = '10' + '10';
    echo $x;
    ?>
</body>
</html>