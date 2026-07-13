<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php練習中だぜ</title>
</head>
<body>
    <?php
    //連想配列はキーになる値を省略して書くこともできる
    //その場合、キーは左から０から始まる連番に自動で登録される(phpのみ)
    $x = ['清水' , '二岡' , '高橋' , '松井'];
    echo $x[0];
    echo '<br/>';
    echo $x [1];
    echo '<br/>';
    echo '<br/>';
    //array_pushについて
    //前に作成した連想配列に内容を追加できる
    array_push($x, '清原' , '江藤' , '元木');
    var_dump($x);
    //連想配列に新しい値を１つだけ追加したい場合は下記でよい
    //下記の式であれば１つだけ追加できるため、使いわける
    $x[] = '川本';
    var_dump($x);
    echo '<br/>';
    echo '<br/>';
    //２つの配列をくっつけて新しい配列を作成する(もともとの配列はそのまま存在する) array_merge(変数 , 変数)
    $a = ['清水' , '二岡' , '高橋' , '松井'];
    $b = ['清原' , '江藤' , '元木'];
    $merged = array_merge($a , $b);
    var_dump($merged);
    echo '<br/>';
    echo '<br/>';
    //配列の先頭に要素を追加する関数　array_unshift(要素名)
    $c = ['悟空' , 'ベジータ' , 'ピッコロ'];
    array_unshift($c, '全王様' , 'ビルス');
    var_dump($c);
    echo '<br/>';
    echo '<br/>';
    //配列の先頭から要素を削除または取り出す(別の変数に移動させる)関数　array_shift(要素名)
    $d = ['全王様' , 'ビルス' , '悟空' , 'ベジータ' , 'ピッコロ'];
    array_shift($d);
    $first = array_shift($d);
    var_dump($d);
    echo '<br/>';
    var_dump($first);
    echo '<br/>';
    echo '<br/>';
    //配列の末尾から要素を削除または取り出す(別の変数に移動させる)関数　array_pop(要素名)
    $e = ['全王様' , 'ビルス' , '悟空' , 'ベジータ' , 'ピッコロ'];
    array_pop($e);
    $second = array_pop($e);
    var_dump($e);
    echo '<br/>';
    var_dump($second);
    //連想配列のキーは文字列または０から始まる連番にすること
    ?>
</body>
</html>