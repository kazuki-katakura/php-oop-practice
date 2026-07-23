<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    echo "<h1>ユーザー管理プログラム</h1>";
    class User
    {
        public $name;
        public $age;

        // コンストラクタ
        public function __construct($name, $age)
        {
            $this->name = $name;
            $this->age = $age;
        }

        // 自己紹介
        public function introduce()
        {
            echo "こんにちは、私は{$this->name}です。{$this->age}歳です。<br>";
        }

        // 成人判定
        public function checkAdult()
        {
            if ($this->age >= 18) {
                echo "{$this->name}さんは成人です。<br>";
            } else {
                echo "{$this->name}さんは未成年です。<br>";
            }
        }
    }

    // ユーザー作成
    $user1 = new User("田中太郎", 25);
    $user2 = new User("佐藤花子", 17);
    $user3 = new User("鈴木一郎", 30);

    // 自己紹介
    echo "<h3>自己紹介</h3>";
    $user1->introduce();
    $user2->introduce();
    $user3->introduce();

    // 成人判定
    echo "<h3>成人判定</h3>";
    $user1->checkAdult();
    $user2->checkAdult();
    $user3->checkAdult();

    ?>

</body>

</html>