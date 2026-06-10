<?php
// Q1 変数と文字列
<?php

$name = '嶋田';

echo "私の名前は「{$name}」です。"

?>


// Q2 四則演算

<?php

$num = 5 * 4;
echo $num . PHP_EOL;

$result = $num / 2;
echo $result;
?>



// Q3 日付操作

<?php

$year  = date('Y');
$month = date('m');
$day   = date('d');
$hour  = date('H');
$minute = date('i');

echo '現在は' . $year . '年' . $month . '月' . $day . '日 ' . $hour . '時' . $minute . '分です。';
?>


// Q4 条件分岐-1 if文

<?php
$device = 'windows';

if ($device === 'windows') 

{echo '使用OSは、windowsです。';}

else {if ($device === 'mac') { echo '使用OSは、macです。';}

else{echo 'どちらでもありません。';}
}

?>

// Q5 条件分岐-2 三項演算子
$age = 24;
$message = ($age > 18) ? '成人です。' : '未成年です。';

echo $message;


// Q6 配列
<?php
$kanto = ['茨城県', '栃木県', '群馬県', '埼玉県', '千葉県', '東京都', '神奈川県'];

echo $kanto[3] . 'と' . $kanto[4] . 'は関東地方の都道府県です。';

?>

// Q7 連想配列-1
<?php

$prefectures = [
    '東京都'   => '新宿区',
    '神奈川県' => '横浜市',
    '千葉県'   => '千葉市',
    '埼玉県'   => 'さいたま市',
    '栃木県'   => '宇都宮市',
    '群馬県'   => '前橋市',
    '茨城県'   => '水戸市',
];

foreach ($prefectures as $capital) {
    echo $capital . PHP_EOL;
}
?>

// Q8 連想配列-2
foreach ($prefectures as $pref => $capital) {
    if ($pref === '埼玉県') {
        echo $pref . 'の県庁所在地は、' . $capital . 'です。' . PHP_EOL;
    }
}

// Q9 連想配列-3

$prefectures = [
    '東京都'   => '新宿区',
    '神奈川県' => '横浜市',
    '千葉県'   => '千葉市',
    '埼玉県'   => 'さいたま市',
    '栃木県'   => '宇都宮市',
    '群馬県'   => '前橋市',
    '茨城県'   => '水戸市',
];
$prefectures['愛知県'] = '名古屋市';
$prefectures['大阪府'] = '大阪市';

$kanto_list = ['東京都', '神奈川県', '千葉県', '埼玉県', '栃木県', '群馬県', '茨城県'];


foreach ($prefectures as $pref => $capital) {
   
    if (in_array($pref, $kanto_list, true)) {
        echo $pref . 'の県庁所在地は、' . $capital . 'です。';
    } else {
        echo $pref . 'は関東地方ではありません。';
    }
}

// Q10 関数-1
function hello($name) {
    return $name . "さん、こんにちは。";
}

echo hello("金谷") . "\n";

echo hello("安藤") . "\n";

// Q11 関数-2

function calcTaxInPrice($price) {
    return $price * 1.1;
}

$price = 1000;

$taxInPrice = calcTaxInPrice($price);

echo $price . "円の商品の税込価格は" . $taxInPrice . "円です。\n";

// Q12 関数とif文
function distinguishNum($num) {
    if ($num % 2 === 0) {
        return $num . "は偶数です。";
    } else {
        return $num . "は奇数です。";
    }
}

echo distinguishNum(11) . "\n";

echo distinguishNum(24) . "\n";

// Q13 関数とswitch文

function evaluateGrade($grade) {
    switch ($grade) {
        case 'A':
        case 'B':
            return "合格です。";
        case 'C':
            return "合格ですが追加課題があります。";
        case 'D':
            return "不合格です。";
        default:
            return "判定不明です。講師に問い合わせてください。";
    }
}

echo evaluateGrade('A') . "\n";

echo evaluateGrade('Z') . "\n";


?>