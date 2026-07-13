<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php練習</title>
</head>
<body>
    <?php
    class User {
        private $name;
        private $age;
        private $gender;

        public function __construct($name, $age, $gender) {
            $this->name = $name;
            $this->age = $age;
            $this->gender = $gender;
        }

        public function getGender() {
            return $this->gender;
        }

        public function setGender($value) {
            $this->gender = $value;
        }
    }

    $user = new User('かわもと', 25, '男性');
    echo $user->getGender();
    $user->setGender('おとこ');
    echo $user->getGender();

    // echo $user->name ;　←これは参照できないためエラーになる
    //上記の式は、クラス定義がすべてprivateのため、クラスの外からは参照できないようになっている
    //function getメンバー変数名(){return $this->メンバー変数;}でprivateのクラスからデータを取得できる
    //function setメンバー変数(){return $this->メンバー変数;}でprivateのクラスからデータを取得できる

    //しかし、基本的にgetter,setterは使用しないほうが望ましい
    //基本的にはメンバー変数はすべて公開せず、

    class Master {
        private $name;
        private $age;
        private $gender;

        public function __construct($name, $age, $gender) {
            $this->name = $name;
            $this->age = $age;
            $this->gender = $gender;
        }

        public function isMale() {
            return $this->gender === '男性';
        }

        public function isFemale() {
            return $this->gender === '女性';
        }
    }

    $user = new Master('かわもと', 25, '男');
    var_dump($user->isMale());
    var_dump($user->isFemale());

    if($user->isMale() == 'TRUE') {
        echo '彼は男性です';
    }
    else{
        echo '彼女は女性です';
    }

    //getter,setterを使うと、メンバ変数の変更があった際にgetterに記入しているメンバ変数すべてを変更する必要があるため（工数大）
    //ismale(){return $this->gender === '男性'}のようにbool型で返すような仕組みにしたほうが良い
    ?>
</body>
</html>