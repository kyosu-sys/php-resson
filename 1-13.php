<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php練習中だぜ</title>
</head>
<body>
    <?php
    //クラス構文、オブジェクト指向プログラムについて
    //クラスとは（類）モノの集合、概念を定義する、オブジェクトは集合の中の一つの具体的なモノを指す
    //クラスを書くときは、「データ」「ふるまい」を定義する
    //例えば人間というクラスを定義するとき、、「データ」は[名前、生年月日、身長、体重etc...]
    //「ふるまい」は[寝る、食べる、話す、書く、読むetc...]人間がどんなことをするのかを考える必要がある
    //これらの中でアプリ。ゲームで人間が必要な「データ」「ふるまい」を定義する。全部組み込む必要はない
    class Human {
        private $name;
        private $birthday;
        private $gender;
        //オブジェクトを作るための関数__construct
        //$thisとは、そのクラスのオブジェクトが入っているため、今回だと上の３つのデータが入っている
        //それに__construct()から入ってくるオブジェクトを代入する
        public function __construct($name, $birthday, $gender) {
            $this->name = $name; //クラス内の変数に代入
            $this->birthday = $birthday;
            $this->gebder = $gender;
        }
        //クラスに定義したデータをプロパティ、メンバー変数、フィールドなど、という
        //プロパティの前に書かれているpublicなどを'アクセス修飾子'という

        //プロパティをクラスの外に公開するのがpublicというアクセス修飾子
        //逆に公開しない、参照させないのはprivateというアクセス修飾子
        //特に理由がない場合はすべてprivateでok

        //ここから下で「ふるまい」を定義する（メソッドという）メソッド＝関数
        public function eat() {
            echo "{$this->name}は食べます<br/>";
        }
        public function walk() {
            echo '歩きます<br/>';
        }
    }
    //newで新しくオブジェクトを作成し、Humanというクラスのプロパティに入れる値をここで指定できる
    //コンストラクタとは、オブジェクトをnewしたときにが必ず実行される'最初の処理'をまとめる場所
    //最初の処理は__construct(){処理}のことを指す
    $human = new Human('川本さん', '2000年8月14日', '男');
    $human->eat();
    $human->walk();
    ?>
</body>
</html>