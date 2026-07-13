<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php練習中だぜ</title>
</head>
<body>
    <?php
    if(TRUE){
        echo 'TRUEの時しか出力しないよ';
        echo '<br/>';
    }
    echo 'if文の下に出力しているよ<br/>';
    //if文の演算に論理和、論理積を使用する
    //比較が正しい場合はTRUE,正しくないときはFALSEを出力する
    var_dump(1 < 2);
    echo '<br/>';
    var_dump(2 < 1);
    echo '<br/>';
    var_dump(1 <= 1);
    echo '<br/>';
    //==は両方の値が同じ時にTRUEを出力する、正しくないときはFALSE
    var_dump(1 == 1);
    echo '<br/>';
    var_dump(1 == 2);
    echo '<br/>';
    //!=は両方の値が違うときにTRUE、同じ時はFALSEを出力する
    var_dump(1 != 1);
    echo '<br/>';
    var_dump(1 != 2);
    echo '<br/>';
    //比較の演算も変数を使用可能
    $x = 1;
    $y = 2;
    var_dump($x < $y);
    echo '<br/>';
    var_dump($y < $x);
    echo '<br/>';
    //暗黙の型変換により型が違っても演算ができてしまう言語もあるため、演算をする際は必ず型を同じにすること
    //プログラムエラーの原因になる可能性大
    var_dump(1 == '1');
    echo '<br/>';
    var_dump(1 == '2');
    echo '<br/>';
    //===で厳密な比較ができる（値が同じ且つ型が同じの時にTRUEを出力する）
    //==ではな===を使用することで間違いを防げる
    var_dump(1 === '1');
    echo '<br/>';
    var_dump(1 === '2');
    echo '<br/>';
    ?>
    
</body>
</html>