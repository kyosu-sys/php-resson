<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php練習中だぜ</title>
</head>
<body>
    <?php
    //forとは、同じ処理を指定した回数繰り返しさせる関数
    //関数公式→　for (初期化処理; 継続条件(bool型で書く); 更新処理){
    //処理（echo 'こんにちは'など）
    //}
    //下に書かれている$i++とは、$i + 1と同じ意味である（省略型）
    for ($i = 0; $i < 10; $i++) {
        echo 'こんにちは';
        echo '<br/>';
    }
    echo $i;
    echo '<br/>';
    for ($i = 0; $i < 10; $i++) {
        $count = (string) $i;
        echo $i . '回目の繰り返しです';
        echo '<br/>';
    }
     //文字列の埋め込み方(変数を文字列内に直接いれる)
     //''ではなく、""を使用した時のみ文字列の中に｛｝で変数を入れるとそのまま結合されて出力される
       echo "{$count}回目の出力です";

       //for文の中にfor文を入れた式
       //上側のfor文が１回動くと下側のfor文は継続条件分繰り返す×上側の継続条件分繰り返すという動きになる
       for ($x = 1; $x < 10; $x++) {
        for ($y = 1; $y < 10; $y++){
            $z = $x * $y;
            echo "{$x}*{$y}={$z}";
            echo '<br/>';
        }
       }
    ?>
</body>
</html>