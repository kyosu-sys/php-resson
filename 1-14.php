<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>クラスについて自主練習</title>
</head>
<body>
    <?php
    class DBD {
        private $killer;
        private $survivar;
        private $item;
        private $map;
        private $bloodpoint;

        public function __construct($killer, $surviver,$item, $map, $bloodpoint){
            $this->killer = $killer;
            $this->surviver = $surviver;
            $this->item = $item;
            $this->map = $map;
            $this->bloodpoint = $bloodpoint;
        }
        public function attack() {
            echo "{$this->killer}は{$this->surviver}に攻撃します<br/>";
        }
        public function repair() {
            echo "{$this->surviver}は発電機を修理します<br/>";
        }
        public function getpoint() {
            echo "{$this->killer}と{$this->surviver}は対戦後に{$this->bloodpoint}がもらえます<br/>";
        }
        public function battle() {
            echo "{$this->killer}と{$this->surviver}は{$this->map}でバトルをします<br/>";
        }
        public function use() {
            if("{$this->item}" === 'ライト'){
                echo "{$this->killer}の目をくらませることができます<br/>";
            }
            else {
                echo "{$this->surviver}はケガを治療することができます<br/>";
            }
        }
    }
    $DBD = new DBD('マイケル・マイヤーズ', 'メグ・トーマス', '医療キット', 'レリー記念研究所', 'ブラッドポイント');
    $DBD->attack();
    $DBD->repair();
    $DBD->getpoint();
    $DBD->use();

    $DBD = new DBD('ハントレス', 'デイビッド', 'ライト', 'コールドウィンドファーム', 'ブラッドポイント');
    $DBD->attack();
    $DBD->repair();
    $DBD->battle();
    $DBD->use();
    ?>
</body>
</html>