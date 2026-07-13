<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php練習中だぜ</title>
</head>
<body>
    <?php
    //関数とは、データを与えて違う値を返してくれるものを言う
    $array = [1 , 2, 3 , 4 , 5] ;
    $x = count($array) ;
    echo $x ;
    echo '<br/>' ;

    //ユーザー定義関数とは、自分でほしい関数を作ること　↓引数は３個くらいにし、変数を指定すること
    //公式→　function 関数名 好きな名前でok($引数１, $引数2) {
    //     処理を書く　　
    //    return 返り値 ;　　
    //}
    function add($x , $y) {
        $z = $x + $y ;
        return $z ;
    }
    //上の関数で指定した変数(仮引数)に値(実引数)を与えて、返り値をもらう
    $sum = add(15 , 6);
    echo $sum;
    echo '<br/>';
    //ローカル変数とグローバル変数について
    //ローカル変数とは、各関数の中（）内で有効な変数のこと(身内のあだ名みたいな)
     function send($x , $y) {
        $z = $x + $y ;
        return $z ;
    //$zや$X,$yはローカル変数になる
    }
    $z = 0;
    $a = 20;
    $b = 10;

    $sum = add($a, $b);
    echo $sum;
    echo '<br/>';
    //$zを指定した関数の外で新しく$zという変数を作成した場合、関数の外でechoすると外の$zが適用される
    //これがグローバル変数(全データ共通的な)変数の範囲をスコープという
    echo $z;
    //voidとは、引数、返り値に指定でき、値を指定しない、返さないといった意味になる
    ?>
</body>
</html>