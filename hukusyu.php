<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php久しぶり</title> 
</head>
<body>
    <?php
    $score = 130;
    if($score <=100) {echo $score . 'ですか、経験者ですね';}
    else {echo $score . 'ですか、初心者ですね';}
    echo '<br/>';

    var_dump($score);
    echo '<br/>';

    $score = 90;
    if($score <=85) {echo $score . 'かぁ、、、上手すぎませんか？';}
    elseif($score <=95) {echo $score . 'ですか、上手いですね！';}
    else{echo $score . 'ですか、まだまだ練習が足りませんねぇ';}

    echo '<br/>';
    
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