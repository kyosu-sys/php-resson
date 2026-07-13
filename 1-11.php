<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php練習中だぜ</title>
</head>
<body>
    <?php
    //break文とは、for文で繰り返し処理中にこれ以上繰り返す必要がないときに強制的に終わらせる関数
    $arr = [90 , 87 , 66 , 45 , 19 , 45 , 49 ];

    //配列の要素数を取得
    $num = count($arr);

    $message = '含まれていません';

    for ($i = 0; $i < $num; $i++) {
        $value = $arr[$i];
        if($value % 3 === 0){
            $message = '含まれています';
            break;
        }
    }
    echo $message;
    echo '<br/>';
    //配列の中に３で割るとint型の０になる値がある場合は'含まれています'を代入する仕組み

    //continue文とは、ある繰り返し中にそれ以上処理をせずに次のループに行きたいときに使用する
    //(途中で中断して次のループへ行く)
    $arr = [90 , 87 , 66 , 45 , 19 , 45 , 49 ];

    //配列の要素数を取得
    $num = count($arr);

    $sum = 0;

    for ($i = 0; $i < $num; $i++) {
        $value = $arr[$i];
        if ($value % 2 === 1) {
            continue;
        }
           $sum += $value;
    }
    echo $sum;
    //while文とは、for文の短縮形？初期化処理と更新処理が別々につくれるため、複雑な式の時に使用しやすい
    //while文の公式→　while(継続条件式)｛処理｝

    //初期化処理
    //while(継続条件式)｛処理
    // }
    //更新処理

    echo '<br/>';

    //foreach文とは、連想配列の要素を一つずつ取り出したいときに使用する
    //公式→　foreach(連想配列 as 変数名)｛処理｝
    $arr = [1 , 2 , 3 , 4 , 5];
    foreach($arr as $value) {
        echo $value;
        echo '<br/>';
    }

    //連想配列を使用してforeachを使用する場合
    //foreachで出力するときは必ず変数を設定する
    $dokkan = [
        'カカロット' => '孫悟空',
        'ベジータ王子' => 'ベジータ',
        '戦闘力53万' => 'フリーザ',
        '重たい道着' => 'ピッコロ'
    ];

    foreach($dokkan as $adana => $name) {
        echo "{$adana}はドラゴンボールに登場する{$name}です";
        echo '<br/>';
    }

    
    ?>
</body>
</html>