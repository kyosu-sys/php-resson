<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php練習中だぜ</title>
</head>
<body>
    <?php
    //連想配列について(arrayとも言う)
    //変数に固有名をつけることができ、固有名を入力するとそれに紐づけられた値が取り出せる
    //連想配列は複数の値を登録できる。複数の場合は間に,が必要
    $hasira = [
        '水柱' => '富岡義勇',
        '蟲柱' => '胡蝶しのぶ',
        '炎柱' => '煉獄杏寿郎',
        '音柱' => '宇随天元',
        '霞柱' => '時透無一郎',
        '恋柱' => '甘露寺蜜璃',
        '岩柱' => '悲鳴嶼行冥',
        '蛇柱' => '伊黒小芭内',
        '風柱' => '不死川実弥'

    ];
    var_dump($hasira);
    echo '<br/>';
    echo $hasira['水柱'];
    $hasira['水柱'] = '竈門炭次郎';
    echo '<br/>';
    echo $hasira['水柱'];


    ?>
</body>
</html>