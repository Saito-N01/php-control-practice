<?php
$students = [
    ["name" => "田中太郎", "score" => 85],
    ["name" => "佐藤花子", "score" => 92],
    ["name" => "鈴木一郎", "score" => 78],
    ["name" => "高橋美咲", "score" => 65],
    ["name" => "伊藤健太", "score" => 58],
];

// 評価判定関数
function getGrade($score)
{
    if ($score >= 90) {
        return "A";
    } elseif ($score >= 80) {
        return "B";
    } elseif ($score >= 70) {
        return "C";
    } elseif ($score >= 60) {
        return "D";
    } else {
        return "F";
    }
}

echo "<h1>成績判定システム</h1>";
echo "<h2>[個別成績]</h2>";

foreach ($students as $student) {
    $grade = getGrade($student['score']);
    echo "{$student['name']}:{$student['score']}点 - 評価{$grade}<br>";
}

echo "<h2>[統計情報]</h2>";

$pass_count = 0;
$fail_count = 0;

foreach ($students as $student) {
    if ($student["score"] >= 60) {
        $pass_count++;
    } else {
        $fail_count++;
    }
}

$total_score = 0;
foreach ($students as $student) {
    $total_score += $student["score"];
}
$average = $total_score / count($students);

echo "
合格者数: {$pass_count}人<br>
不合格者数: {$fail_count}人<br>
平均点: " . number_format($average, 1) . "点<br>";

