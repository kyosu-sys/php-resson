<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php練習中だぜ</title>
</head>
<body>
    <?php
    //if-else構文について
    //elseは３個の条件でも作れる
    $x = -6;
    if ($x >= 0) {
        echo 'プラスだよ';
    } else {
        echo 'マイナスだよ';
    }
    echo '<br/>';
    
    //ここから下はifの中にifを入れた構文

    $x = -10003;
    if($x > 2) {
        if ($x % 2 === 0) {
            echo '正の偶数だよ';
        } else {
            echo '正の奇数だよ';
        }
    } else if ($x < 0) {
        if ($x % 2 === 0){
            echo '負の偶数だよ';
        } else {
            echo '負の奇数だよ';
        }
    } else{
        echo '0だよ';
    }
    ?>
    
</body>
</html>