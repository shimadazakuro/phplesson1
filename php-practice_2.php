<?php
// Q1 tic-tac問題
for ($i = 1; $i <= 100; $i++) {
    if ($i % 4 === 0 && $i % 5 === 0) {
        echo "tic-tac\n";
    } elseif ($i % 4 === 0) {
        echo "tic\n";
    } elseif ($i % 5 === 0) {
        echo "tac\n";
    } else {
        echo $i . "\n";
    }
}

// Q2 多次元連想配列
echo $personalInfos[1]['name'] . 'の電話番号は' . $personalInfos[1]['tel'] . 'です。';

echo "{$number}番目の{$info['name']}のメールアドレスは{$info['mail']}で、電話番号は{$info['tel']}です。\n";

$personalInfos[0]['age'] = $ageList[0];
$personalInfos[1]['age'] = $ageList[1];
$personalInfos[2]['age'] = $ageList[2];
// Q3 オブジェクト-1
$student= new Student(120,'山田隆夫');

 echo '学籍番号' . $student->studentId. '番の生徒は' . $student->studentName . 'です。';

// Q4 オブジェクト-2
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend($PHP)
    {
        
        echo "{$this->studentName}は{$PHP}の授業に参加しました。学籍番号：{$this->studentId}";
    }
}

$yamada = new Student(120, '山田');
$yamada->attend('PHP');


// Q5 定義済みクラス
$date= new DateTime("-1 months");

echo $date->format('Y-m-d');


$start        = new DateTime('1992-4-25');
$end          = new DateTime();
$intervalDays = $start->diff($end);
$useDays      = $intervalDays->format('%a');


echo ('あの日から'.$useDays.'日経過しました。');


?>